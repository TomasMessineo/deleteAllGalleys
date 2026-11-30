<?php

/**
 * @file plugins/generic/deleteAllGalleys/controllers/grid/CustomArticleGalleyGridHandler.php
 *
 * Copyright (c) 2026
 * Distributed under the GNU GPL v3.
 *
 * @class CustomArticleGalleyGridHandler
 * @brief Controlador extendido para la cuadrícula de galeradas que agrega el botón de borrado masivo.
 */

namespace APP\plugins\generic\deleteAllGalleys\controllers\grid;

use APP\controllers\grid\articleGalleys\ArticleGalleyGridHandler;
use APP\core\Application;
use APP\facades\Repo;
use APP\notification\NotificationManager;
use PKP\core\JSONMessage;
use PKP\db\DAO;
use PKP\db\DAORegistry;
use PKP\linkAction\LinkAction;
use PKP\linkAction\request\RemoteActionConfirmationModal;
use PKP\notification\NotificationDAO;
use PKP\notification\PKPNotification;
use PKP\security\Role;

class CustomArticleGalleyGridHandler extends ArticleGalleyGridHandler
{
    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();
        $this->addRoleAssignment(
            [Role::ROLE_ID_MANAGER, Role::ROLE_ID_SITE_ADMIN, Role::ROLE_ID_SUB_EDITOR, Role::ROLE_ID_ASSISTANT],
            ['deleteAllGalleys']
        );
    }

    /**
     * @copydoc ArticleGalleyGridHandler::initialize()
     */
    public function initialize($request, $args = null)
    {
        parent::initialize($request, $args);

        if ($this->canEdit()) {
            $this->addAction(new LinkAction(
                'deleteAllGalleys',
                new RemoteActionConfirmationModal(
                    $request->getSession(),
                    __('plugins.generic.deleteAllGalleys.confirmDeleteAll'),
                    __('plugins.generic.deleteAllGalleys.deleteAll'),
                    $request->getRouter()->url($request, null, null, 'deleteAllGalleys', null, $this->getRequestArgs()),
                    'modal_delete'
                ),
                __('plugins.generic.deleteAllGalleys.deleteAll'),
                'delete'
            ));
        }
    }

    /**
     * Elimina todas las galeradas de la publicación actual.
     *
     * @param array $args
     * @param \APP\core\Request $request
     * @return JSONMessage
     */
    public function deleteAllGalleys($args, $request)
    {
        if (!$this->canEdit() || !$request->checkCSRF()) {
            return new JSONMessage(false);
        }

        $publication = $this->getPublication();
        $galleys = Repo::galley()->getCollector()
            ->filterByPublicationIds([$publication->getId()])
            ->getMany();

        $notificationDao = DAORegistry::getDAO('NotificationDAO'); /** @var NotificationDAO $notificationDao */

        foreach ($galleys as $galley) {
            // Repo::galley()->delete elimina la galerada y todos sus archivos asociados (submission_files)
            Repo::galley()->delete($galley);
            $notificationDao->deleteByAssoc(Application::ASSOC_TYPE_REPRESENTATION, $galley->getId());
        }

        if ($this->getSubmission()->getStageId() == WORKFLOW_STAGE_ID_EDITING ||
            $this->getSubmission()->getStageId() == WORKFLOW_STAGE_ID_PRODUCTION) {
            $notificationMgr = new NotificationManager();
            $notificationMgr->updateNotification(
                $request,
                [PKPNotification::NOTIFICATION_TYPE_ASSIGN_PRODUCTIONUSER, PKPNotification::NOTIFICATION_TYPE_AWAITING_REPRESENTATIONS],
                null,
                Application::ASSOC_TYPE_SUBMISSION,
                $this->getSubmission()->getId()
            );
        }

        // DAO::getDataChangedEvent() le indica al componente JS de la grilla que se refresque automáticamente
        return DAO::getDataChangedEvent();
    }
}
