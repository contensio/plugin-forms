<?php

/**
 * Form Builder - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Forms;

use Contensio\Support\Hook;
use Illuminate\Support\ServiceProvider;

class FormsServiceProvider extends ServiceProvider
{
    protected string $ns = 'contensio-forms';

    public function register(): void {}

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', $this->ns);
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadTranslationsFrom(__DIR__ . '/../lang', $this->ns);

        $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');

        $this->app->booted(function () {
            $this->loadRoutesFrom(__DIR__ . '/../routes/public.php');
        });

        Hook::add('contensio/admin/settings-cards', function () {
            return view($this->ns . '::partials.settings-hub-card')->render();
        });
    }

    /**
     * Register the "form-embed" block type so forms can be embedded on any page.
     */
    public function onInstall(): void
    {
        try {
            \Contensio\Models\BlockType::firstOrCreate(
                ['name' => 'form-embed'],
                [
                    'label'       => 'Form',
                    'icon'        => 'bi-ui-checks-grid',
                    'description' => 'Embed a form created with the Form Builder plugin.',
                    'category'    => 'advanced',
                    'is_core'     => false,
                    'plugin'      => 'contensio/plugin-forms',
                    'is_active'   => true,
                ]
            );
        } catch (\Throwable) {
            // BlockType model may not exist yet during first install
        }
    }

    public function onEnable(): void {}
    public function onDisable(): void {}
    public function onUninstall(): void {}
}
