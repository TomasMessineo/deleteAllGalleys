<?php

/**
 * @file plugins/generic/deleteAllGalleys/DeleteAllGalleysPlugin.php
 *
 * Copyright (c) 2026
 * Distributed under the GNU GPL v3.
 *
 * @class DeleteAllGalleysPlugin
 * @brief Plugin para permitir el borrado masivo de galeradas en la sección de publicación.
 */

namespace APP\plugins\generic\deleteAllGalleys;

use PKP\plugins\GenericPlugin;
use PKP\plugins\Hook;

class DeleteAllGalleysPlugin extends GenericPlugin
{
    /**
     * @copydoc Plugin::register()
     */
    public function register($category, $path, $mainContextId = null)
    {
        if (parent::register($category, $path, $mainContextId)) {
            if ($this->getEnabled($mainContextId)) {
                Hook::add('LoadComponentHandler', [$this, 'setupComponentHandler']);
            }
            return true;
        }
        return false;
    }

    /**
     * @copydoc Plugin::getDisplayName()
     */
    public function getDisplayName()
    {
        return __('plugins.generic.deleteAllGalleys.displayName');
    }

    /**
     * @copydoc Plugin::getDescription()
     */
    public function getDescription()
    {
        return __('plugins.generic.deleteAllGalleys.description');
    }

    /**
     * @copydoc Plugin::isSitePlugin()
     */
    public function isSitePlugin()
    {
        return true;
    }

    /**
     * Habilitado por defecto para facilitar el uso local/interno.
     *
     * @copydoc LazyLoadPlugin::getEnabled()
     */
    public function getEnabled($mainContextId = null)
    {
        return $this->getSetting(0, 'enabled') ?? $this->getSetting($mainContextId ?? 1, 'enabled') ?? true;
    }

    /**
     * Intercepta la carga del controlador de cuadrícula de galeradas
     * para inyectar la acción de borrado masivo.
     *
     * @param string $hookName
     * @param array $args [component, op, componentInstance]
     * @return bool
     */
    public function setupComponentHandler($hookName, $args)
    {
        $component = &$args[0];
        $op = &$args[1];
        $componentInstance = &$args[2];

        if ($component === 'grid.articleGalleys.ArticleGalleyGridHandler') {
            require_once __DIR__ . '/controllers/grid/CustomArticleGalleyGridHandler.php';
            $componentInstance = new \APP\plugins\generic\deleteAllGalleys\controllers\grid\CustomArticleGalleyGridHandler();
            return true;
        }

        return false;
    }
}

if (!defined('PKP_STRICT_MODE') || !PKP_STRICT_MODE) {
    class_alias('\APP\plugins\generic\deleteAllGalleys\DeleteAllGalleysPlugin', '\DeleteAllGalleysPlugin');
}
