<?php
global $app_list_strings;

/**
 * Class to fetch the Customized Dropdowns
 */
class RTFetchDropdownOptions
{
    /**
     * Translates the fields' dom given in requests. 
     */
    public static function fetchDropdownOptions($modulesList)
    {
        $response = [];
        foreach ($modulesList as $module => $fields) {
            foreach($fields as $field){
                $response[$module][$field] = translate($field);
            }
        }
        return $response;
    }
}
