<?php

namespace App\Helpers;

class TooltipHelper
{
    /**
     * Get tooltip text for a specific action.
     *
     * @param string $action
     * @param string $context
     * @param array $replacements
     * @return string
     */
    public static function action(string $action, string $context = null, array $replacements = []): string
    {
        $key = $context ? "tooltips.{$context}.{$action}" : "tooltips.actions.{$action}";
        $tooltip = config($key, ucfirst(str_replace('_', ' ', $action)));
        
        return self::processReplacements($tooltip, $replacements);
    }

    /**
     * Get tooltip text for navigation items.
     *
     * @param string $item
     * @param array $replacements
     * @return string
     */
    public static function navigation(string $item, array $replacements = []): string
    {
        $tooltip = config("tooltips.navigation.{$item}", ucfirst(str_replace('_', ' ', $item)));
        return self::processReplacements($tooltip, $replacements);
    }

    /**
     * Get tooltip text for status indicators.
     *
     * @param string $status
     * @param array $replacements
     * @return string
     */
    public static function status(string $status, array $replacements = []): string
    {
        $tooltip = config("tooltips.status.{$status}", ucfirst(str_replace('_', ' ', $status)));
        return self::processReplacements($tooltip, $replacements);
    }

    /**
     * Get tooltip text for academic items.
     *
     * @param string $item
     * @param array $replacements
     * @return string
     */
    public static function academic(string $item, array $replacements = []): string
    {
        $tooltip = config("tooltips.academic.{$item}", ucfirst(str_replace('_', ' ', $item)));
        return self::processReplacements($tooltip, $replacements);
    }

    /**
     * Get tooltip text for user-related actions.
     *
     * @param string $userType
     * @param string $action
     * @param array $replacements
     * @return string
     */
    public static function user(string $userType, string $action, array $replacements = []): string
    {
        $tooltip = config("tooltips.users.{$userType}.{$action}");
        
        if (!$tooltip) {
            $tooltip = config("tooltips.actions.{$action}", ucfirst(str_replace('_', ' ', $action)));
        }
        
        return self::processReplacements($tooltip, $replacements);
    }

    /**
     * Get tooltip text for feature-specific actions.
     *
     * @param string $feature
     * @param string $action
     * @param array $replacements
     * @return string
     */
    public static function feature(string $feature, string $action, array $replacements = []): string
    {
        $tooltip = config("tooltips.features.{$feature}.{$action}");
        
        if (!$tooltip) {
            $tooltip = config("tooltips.actions.{$action}", ucfirst(str_replace('_', ' ', $action)));
        }
        
        return self::processReplacements($tooltip, $replacements);
    }

    /**
     * Get tooltip text for form fields.
     *
     * @param string $field
     * @param array $replacements
     * @return string
     */
    public static function form(string $field, array $replacements = []): string
    {
        $tooltip = config("tooltips.forms.{$field}", ucfirst(str_replace('_', ' ', $field)));
        return self::processReplacements($tooltip, $replacements);
    }

    /**
     * Get tooltip text for keyboard shortcuts.
     *
     * @param string $shortcut
     * @param array $replacements
     * @return string
     */
    public static function shortcut(string $shortcut, array $replacements = []): string
    {
        $tooltip = config("tooltips.shortcuts.{$shortcut}", ucfirst(str_replace('_', ' ', $shortcut)));
        return self::processReplacements($tooltip, $replacements);
    }

    /**
     * Get custom tooltip with dynamic content.
     *
     * @param string $text
     * @param array $replacements
     * @return string
     */
    public static function custom(string $text, array $replacements = []): string
    {
        return self::processReplacements($text, $replacements);
    }

    /**
     * Generate tooltip for CRUD operations with context.
     *
     * @param string $action (create, read, update, delete)
     * @param string $resource (student, teacher, class, etc.)
     * @param array $replacements
     * @return string
     */
    public static function crud(string $action, string $resource, array $replacements = []): string
    {
        $templates = [
            'create' => 'Create new :resource',
            'read' => 'View :resource details',
            'update' => 'Edit :resource information',
            'delete' => 'Delete :resource permanently',
            'view' => 'View :resource details',
            'edit' => 'Edit :resource information',
            'show' => 'View :resource details',
            'destroy' => 'Delete :resource permanently',
        ];

        $template = $templates[$action] ?? "Perform :action on :resource";
        $replacements = array_merge([
            ':action' => ucfirst($action),
            ':resource' => ucfirst($resource),
        ], $replacements);

        return self::processReplacements($template, $replacements);
    }

    /**
     * Generate tooltip for button with icon.
     *
     * @param string $icon
     * @param string $action
     * @param string $context
     * @return string
     */
    public static function button(string $icon, string $action, string $context = null): string
    {
        // Map common icons to actions if action is empty
        $iconActions = [
            'eye' => 'view',
            'edit' => 'edit',
            'trash' => 'delete',
            'plus' => 'add',
            'save' => 'save',
            'search' => 'search',
            'filter' => 'filter',
            'download' => 'download',
            'upload' => 'upload',
            'print' => 'print',
            'share' => 'share',
        ];

        if (empty($action) && isset($iconActions[$icon])) {
            $action = $iconActions[$icon];
        }

        return self::action($action, $context);
    }

    /**
     * Process replacements in tooltip text.
     *
     * @param string $text
     * @param array $replacements
     * @return string
     */
    private static function processReplacements(string $text, array $replacements): string
    {
        foreach ($replacements as $key => $value) {
            $text = str_replace($key, $value, $text);
        }
        
        return $text;
    }

    /**
     * Generate tooltip attributes for HTML elements.
     *
     * @param string $text
     * @param string $placement
     * @param string $theme
     * @return string
     */
    public static function attributes(string $text, string $placement = 'top', string $theme = 'default'): string
    {
        return sprintf(
            'data-tooltip="%s" data-placement="%s" data-theme="%s"',
            htmlspecialchars($text, ENT_QUOTES),
            $placement,
            $theme
        );
    }

    /**
     * Generate contextual tooltip based on user role and current page.
     *
     * @param string $action
     * @param string $resource
     * @param \App\Models\User|null $user
     * @return string
     */
    public static function contextual(string $action, string $resource, $user = null): string
    {
        $user = $user ?? auth()->user();
        
        if (!$user) {
            return self::crud($action, $resource);
        }

        // Get user's primary role
        $role = $user->roles->first()?->name ?? 'user';

        // Generate role-specific tooltip
        $contextualTooltips = [
            'admin' => [
                'view' => 'View and manage :resource details',
                'edit' => 'Edit :resource information and settings',
                'delete' => 'Remove :resource from system',
            ],
            'teacher' => [
                'view' => 'View :resource information',
                'edit' => 'Update :resource details',
                'delete' => 'Delete :resource',
            ],
            'parent' => [
                'view' => 'View :resource information',
            ],
            'student' => [
                'view' => 'View your :resource information',
            ],
        ];

        $template = $contextualTooltips[$role][$action] ?? self::crud($action, $resource);
        
        return self::processReplacements($template, [':resource' => $resource]);
    }
} 