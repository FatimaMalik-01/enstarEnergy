<?php 
 //WARNING: The contents of this file are auto-generated


/*********************************************************************************
 * This file is part of QuickCRM Mobile CE.
 * QuickCRM Mobile CE is a mobile client for SugarCRM
 *
 * Author : NS-Team (http://www.ns-team.fr)
 *
 * QuickCRM Mobile CE is licensed under GNU General Public License v3 (GPLv3)
 *
 * You can contact NS-Team at NS-Team - 55 Chemin de Mervilla - 31320 Auzeville - France
 * or via email at infos@ns-team.fr
 *
 ********************************************************************************/

$admin_option_defs=array();
$admin_option_defs['Administration']['quickcrm_update']= array('Administration','LBL_UPDATE_QUICKCRM_TITLE','LBL_UPDATE_QUICKCRM','./index.php?module=Administration&action=updatequickcrm');


$admin_option_defs['Administration'] = array_merge((array)$admin_group_header[1][3]['Administration'],(array)$admin_option_defs['Administration']);

$admin_group_header[1]= array('LBL_ADMINISTRATION_HOME_TITLE','',false,$admin_option_defs, 'LBL_ADMINISTRATION_HOME_DESC');






$admin_option_defs=array();
$admin_option_defs['Administration']['reschedule']= array('Calls_Reschedule','LBL_RESCHEDULE_ADMIN','LBL_RESCHEDULE_ADMIN_DESC','./index.php?module=Administration&action=Reschedule_admin');

if (isset($admin_group_header['sagility']))  $admin_option_defs['Administration'] = array_merge((array)$admin_option_defs['Administration'], (array)$admin_group_header['sagility'][3]['Administration']);

$admin_group_header['sagility'] = array(
    'LBL_SALESAGILITY_ADMIN',
    '',
    false,
    $admin_option_defs,
    ''
);





/*********************************************************************************
 * This file is part of package GSync for Gmail.
 * 
 * Author : Variance InfoTech PVT LTD (http://www.varianceinfotech.com)
 * All rights (c) 2022 by Variance InfoTech PVT LTD
 *
 * This Version of Gsync for Gmail is licensed software and may only be used in 
 * alignment with GSync License Agreement received with this Software.
 * This Software is copyrighted and may not be further distributed without
 * written consent of Variance InfoTech PVT LTD
 * 
 * You can contact via email at info@varianceinfotech.com
 * 
 ********************************************************************************/
require_once('modules/VIGsyncGmailLicenseAddon/license/VIGsyncGmailOutfittersLicense.php');
require_once('include/MVC/Controller/SugarController.php');
global $sugar_config;
global $theme;
$dynamicURL = $sugar_config['site_url'];
$url = $dynamicURL."/index.php?module=VIGsyncGmailLicenseAddon&action=license";
$sqlLicenseCheck = "SELECT * from config where name = 'lic_gsync-for-gmail'";
$result = $GLOBALS['db']->query($sqlLicenseCheck);
$selectResultData = $GLOBALS['db']->fetchRow($GLOBALS['db']->query($sqlLicenseCheck));
if(!empty($selectResultData)){
    $validate_license = VIGsyncGmailOutfittersLicense::isValid('VIGsyncGmailLicenseAddon');
    if($validate_license !== true) {
        if(is_admin($current_user)) {
            SugarApplication::appendErrorMessage('VIGsyncGmailLicenseAddon is no longer active due to the following reason: '.$validate_license.' Users will have limited to no access until the issue has been addressed <a href='.$url.'>Click Here</a>');
        }//end of if
        echo '<h2><p class="error">VIGsyncGmailLicenseAddon is no longer active</p></h2><p class="error">Please renew your subscription or check your license configuration.</p><a href='.$url.'>Click Here</a>';
    }else{
        foreach ($admin_group_header as $key => $value) {
            $values[] = $value[0];
        }//end of foreach   
        if (in_array("Other", $values)){
            $array['GsyncGmail'] = array('GsyncGmail',
                                                      $mod_strings["LBL_GSYNC_GMAIL"],
                                                      $mod_strings["LBL_GSYNC_GMAIL_DESCRIPTION"],
                                                      './index.php?module=Administration&action=vi_gsyncgmailconfig',
                                                      'gsync-gmail');
            $admin_group_header['Other'][3]['Administration'] = array_merge($admin_group_header['Other'][3]['Administration'],$array);
        }else{
            $admin_option_defs = array();
            $admin_option_defs['Administration']['GsyncGmail'] = array(
                //Icon name. Available icons are located in ./themes/default/images
                'GsyncGmail',

                //Link name label 
                $mod_strings["LBL_GSYNC_GMAIL"],

                //Link description label
                $mod_strings["LBL_GSYNC_GMAIL_DESCRIPTION"],

                //Link URL
                './index.php?module=Administration&action=vi_gsyncgmailconfig',
                'gsync-gmail',
            );
            $admin_group_header['Other'] = array(
                //Section header label
                'Other',

                //$other_text parameter for get_form_header()
                '',

                //$show_help parameter for get_form_header()
                false,

                //Section links
                $admin_option_defs,

                //Section description label
                ''
            );
        }//end of else   
    }//end of else
}else{
    foreach ($admin_group_header as $key => $value) {
        $values[] = $value[0];
    }//end of foreach
    if (in_array("Other", $values)) {
        $array['GsyncGmail'] = array('GsyncGmail',$mod_strings["LBL_GSYNC_GMAIL"],
                                                          $mod_strings["LBL_GSYNC_GMAIL_DESCRIPTION"],
                                                          './index.php?module=VIGsyncGmailLicenseAddon&action=license',
                                                          'gsync-gmail');
        $admin_group_header['Other'][3]['Administration'] = array_merge($admin_group_header['Other'][3]['Administration'],$array);
    }else{
        $admin_option_defs = array();
        $admin_option_defs['Administration']['GsyncGmail'] = array(
            //Icon name. Available icons are located in ./themes/default/images
            'GsyncGmail',

            //Link name label 
            $mod_strings["LBL_GSYNC_GMAIL"],

            //Link description label
            $mod_strings["LBL_GSYNC_GMAIL_DESCRIPTION"],

            //Link URL
            './index.php?module=VIGsyncGmailLicenseAddon&action=license',
            'gsync-gmail'
        );
        $admin_group_header['Other'] = array(
            //Section header label
            'Other',

            //$other_text parameter for get_form_header()
            '',

            //$show_help parameter for get_form_header()
            false,

            //Section links
            $admin_option_defs,

            //Section description label
            ''
        );
    }//end of else
}//end of else


$admin_option_defs=array();
$admin_option_defs['Administration']['securitygroup_management']= array('SecurityGroups','LBL_MANAGE_SECURITYGROUPS_TITLE','LBL_MANAGE_SECURITYGROUPS','./index.php?module=SecurityGroups&action=index');
$admin_option_defs['Administration']['securitygroup_config']= array('SecurityGroups','LBL_CONFIG_SECURITYGROUPS_TITLE','LBL_CONFIG_SECURITYGROUPS','./index.php?module=SecurityGroups&action=config');

$admin_option_defs['Administration'] = array_merge((array)$admin_group_header[0][3]['Administration'], (array)$admin_option_defs['Administration']);


$admin_group_header[0]= array('LBL_USERS_TITLE','',false,array_merge((array)$admin_group_header[0][3], (array)$admin_option_defs), 'LBL_USERS_DESC');




/**
 *  SugarCRM 7 Admin Link Notes
 * 
 *  http://support.sugarcrm.com/02_Documentation/04_Sugar_Developer/
 *      Sugar_Developer_Guide_7.0/50_Extension_Framework/Extensions/Administration
 *  
 *  $admin_option_defs = array();
 *  $admin_option_defs['Administration']['Section_Key'] = array(
 *      'Administration', // Icon name. Available icons in ./themes/default/images
 *      'LBL_LINK_NAME', //Link name label
 *      'LBL_LINK_DESCRIPTION', //Link description label
 *      'index.php?module=tag_Tags&action=Settings' //Link URL
 *  );
 * 
 *  $admin_group_header[] = array(
 *      'LBL_SECTION_HEADER', //Section header label
 *      '', //$other_text parameter for get_form_header()
 *      false, //$show_help parameter for get_form_header()
 *      $admin_option_defs, //Section links
 *      'LBL_SECTION_DESCRIPTION' //Section description label
 *  );
 * 
 */


$admin_option_defs = array();

// $admin_option_defs['Panel_Key']['Section_Key']

$admin_option_defs['jjwg_Maps']['config'] = array(
    'Administration', 
    'LBL_JJWG_MAPS_ADMIN_CONFIG_TITLE', 
    'LBL_JJWG_MAPS_ADMIN_CONFIG_DESC', 
    './index.php?module=jjwg_Maps&action=config'
    );
$admin_option_defs['jjwg_Maps']['geocoded_counts'] = array(
    'Contacts', 
    'LBL_JJWG_MAPS_ADMIN_GEOCODED_COUNTS_TITLE', 
    'LBL_JJWG_MAPS_ADMIN_GEOCODED_COUNTS_DESC', 
    './index.php?module=jjwg_Maps&action=geocoded_counts'
);
$admin_option_defs['jjwg_Maps']['geocoding_test'] = array(
    'CreateContacts', 
    'LBL_JJWG_MAPS_ADMIN_GEOCODING_TEST_TITLE', 
    'LBL_JJWG_MAPS_ADMIN_GEOCODING_TEST_DESC', 
    './index.php?module=jjwg_Maps&action=geocoding_test'
);
$admin_option_defs['jjwg_Maps']['geocode_addresses'] = array(
    'CreateContacts', 
    'LBL_JJWG_MAPS_ADMIN_GEOCODE_ADDRESSES_TITLE', 
    'LBL_JJWG_MAPS_ADMIN_GEOCODE_ADDRESSES_DESC', 
    './index.php?module=jjwg_Maps&action=geocode_addresses'
);
$admin_option_defs['jjwg_Maps']['donate'] = array(
    'Opportunities', 
    'LBL_JJWG_MAPS_ADMIN_DONATE_TITLE', 
    'LBL_JJWG_MAPS_ADMIN_DONATE_DESC', 
    './index.php?module=jjwg_Maps&action=donate'
);
$admin_option_defs['jjwg_Maps']['address_cache'] = array(
    'Contacts', 
    'LBL_JJWG_MAPS_ADMIN_ADDRESS_CACHE_TITLE', 
    'LBL_JJWG_MAPS_ADMIN_ADDRESS_CACHE_DESC', 
    './index.php?module=jjwg_Address_Cache&action=index'
);


$admin_group_header[]= array(
    'LBL_JJWG_MAPS_ADMIN_HEADER', 
    '', 
    false, 
    $admin_option_defs, 
    'LBL_JJWG_MAPS_ADMIN_DESC'
);



/**
 *
 * @package Advanced OpenDiscovery
 * @copyright SalesAgility Ltd http://www.salesagility.com
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU AFFERO GENERAL PUBLIC LICENSE as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU AFFERO GENERAL PUBLIC LICENSE
 * along with this program; if not, see http://www.gnu.org/licenses
 * or write to the Free Software Foundation,Inc., 51 Franklin Street,
 * Fifth Floor, Boston, MA 02110-1301  USA
 *
 * @author Salesagility Ltd <support@salesagility.com>
 */
$admin_option_defs = array();
$admin_option_defs['Administration']['aod'] = array(
    'edit',
    'LBL_AOD_SETTINGS',
    'Change settings for Advanced OpenDiscovery',
    './index.php?module=Administration&action=AODAdmin'
);
if (isset($admin_group_header['sagility']))  $admin_option_defs['Administration'] = array_merge((array)$admin_option_defs['Administration'], (array)$admin_group_header['sagility'][3]['Administration']);

$admin_group_header['sagility'] = array(
    'LBL_SALESAGILITY_ADMIN',
    '',
    false,
    $admin_option_defs,
    ''
);


$admin_option_defs = array();
$admin_option_defs['Administration']['aos'] = array(
    'edit',
    'LBL_AOS_SETTINGS',
    'LBL_CHANGE_SETTINGS',
    './index.php?module=Administration&action=AOSAdmin'
);

if (isset($admin_group_header['sagility']))  $admin_option_defs['Administration'] = array_merge((array)$admin_option_defs['Administration'], (array)$admin_group_header['sagility'][3]['Administration']);

$admin_group_header['sagility'] = array(
    'LBL_SALESAGILITY_ADMIN',
    '',
    false,
    $admin_option_defs,
    ''
);


/**
 *
 * @package Advanced OpenPortal
 * @copyright SalesAgility Ltd http://www.salesagility.com
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU AFFERO GENERAL PUBLIC LICENSE as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU AFFERO GENERAL PUBLIC LICENSE
 * along with this program; if not, see http://www.gnu.org/licenses
 * or write to the Free Software Foundation,Inc., 51 Franklin Street,
 * Fifth Floor, Boston, MA 02110-1301  USA
 *
 * @author Salesagility Ltd <support@salesagility.com>
 */
$admin_option_defs = array();
$admin_option_defs['Administration']['aop'] = array(
    'edit',
    'LBL_AOP_SETTINGS',
    'Change settings for Advanced OpenPortal',
    './index.php?module=Administration&action=AOPAdmin'
);
if (isset($admin_group_header['sagility']))  $admin_option_defs['Administration'] = array_merge((array)$admin_option_defs['Administration'], (array)$admin_group_header['sagility'][3]['Administration']);

$admin_group_header['sagility'] = array(
    'LBL_SALESAGILITY_ADMIN',
    '',
    false,
    $admin_option_defs,
    ''
);

?>