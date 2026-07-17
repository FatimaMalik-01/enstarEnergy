<?php
require_once 'custom/include/License/CRMAssistantOutfittersLicense.php';
if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}
/**validate key*/
if ($_REQUEST['method'] == 'validateKey') {
    CRMAssistantOutfittersLicense::validate();
}
if ($_REQUEST['method'] == 'saveUser') {
    $enabled = html_entity_decode(rtrim(ltrim($_REQUEST["enableUser"], '['), ']'));
    $disable = html_entity_decode(rtrim(ltrim($_REQUEST["disableUser"], '['), ']'));
    $enabled = str_replace('"', "'", $enabled);
    $disable = str_replace('"', "'", $disable);
    if (!empty($enabled)) {
        $update_enabled_users_query = "UPDATE crm__assistant_configuration SET is_enable=1 WHERE user_id IN ($enabled)";
    }
    if (!empty($disable)) {
        $update_disabled_users_query = "UPDATE crm__assistant_configuration SET is_enable=0 WHERE user_id IN ($disable)";
    }
    if (!empty($update_enabled_users_query)) {
        $GLOBALS['db']->query($update_enabled_users_query);
    }
    if (!empty($update_disabled_users_query)) {
        $GLOBALS['db']->query($update_disabled_users_query);
    }
    $admin = new Administration();
    $admin->retrieveSettings();
    if ($admin->settings[$outfitters_config['shortname'] . '_user_count'] != $_REQUEST['user_count']) {
        require 'custom/include/CrmAssistance/config.php';
        $admin->saveSetting($outfitters_config['shortname'], 'user_count', $_REQUEST['user_count']);
        CRMAssistantOutfittersLicense::validate();
    }
}
