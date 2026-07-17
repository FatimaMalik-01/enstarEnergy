<?php
if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}

include_once "include/InlineEditing/InlineEditing.php";

require_once 'include/MVC/View/SugarView.php';
require_once 'custom/include/License/CRMAssistantOutfittersLicense.php';
/**
 * @RT_EasyAppointmentsViewdsconfig
 * This class extends from sugarview and fetches the relevant tpl file to the action and displays it
 */
class ViewRtcaeconfig extends SugarView
{
    /**
     * This method fetches the configuration view and dispalys it using sugar smarty
     */
    public function display()
    {
        $this->ss->assign("license_key", CRMAssistantOutfittersLicense::getKey());
        $this->handleUserConfigurePage();
        $tpl = $this->ss->fetch('custom/modules/Home/tpls/rtcaeconfig.tpl');
        echo $tpl;
    }
    /**Render User configuration tab */
    private function handleUserConfigurePage()
    {
        global $mod_strings;
        global $app_list_strings;
        global $app_strings;
        global $sugar_config;
        $admin = new Administration();
        $admin->retrieveSettings();
        require 'custom/include/CrmAssistance/config.php';
        if (isset($admin->settings[$outfitters_config['shortname'] . '_licensed_user_count'])
            && !empty($admin->settings[$outfitters_config['shortname'] . '_licensed_user_count']) && !empty(CRMAssistantOutfittersLicense::getKey())) {
            $this->ss->assign('licensed_users', $admin->settings[$outfitters_config['shortname'] . '_licensed_user_count']);
            $this->ss->assign('license_key', CRMAssistantOutfittersLicense::getKey());
        } else {
            $this->ss->assign('licensed_users', 0);
        }
        if (isset($admin->settings[$outfitters_config['shortname'] . '_user_count'])
            && !empty($admin->settings[$outfitters_config['shortname'] . '_user_count']) && !empty(CRMAssistantOutfittersLicense::getKey())) {
            $this->ss->assign('ENABLE_USERS_COUNT', $admin->settings[$outfitters_config['shortname'] . '_user_count']);
        }
        $this->ss->assign('APP', $GLOBALS['app_strings']);
        $this->ss->assign('MOD', $GLOBALS['mod_strings']);
        $this->ss->assign('title', "Configure users");
        $enabled = $this->getUser();
        $disabled = $this->getUser(0);
        $this->ss->assign('enabled_users', json_encode($enabled));
        $this->ss->assign('disabled_users', json_encode($disabled));
        $this->ss->assign('USERS_LIMIT_EXCEEDED', "You have exceeded your user limit allowed by license .Please boost user count or remove some users from GSync enabled users section");
    }
/**return users info from crm__assistant_configuration table */
    private function getUser($enable = 1)
    {
        $user = array();
        $query = "SELECT user_name,user_id FROM crm__assistant_configuration JOIN users on users.id=crm__assistant_configuration.user_id WHERE is_enable=$enable and users.deleted=0 and users.deleted=0";
        $result = $GLOBALS['db']->query($query);
        while ($row = $GLOBALS['db']->fetchByAssoc($result)) {
            $user[] = array(
                "user" => $row['user_id'],
                "label" => $row['user_name'],
            );
        }
        return $user;
    }
}
