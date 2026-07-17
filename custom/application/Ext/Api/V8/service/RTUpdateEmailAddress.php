<?php
class RTUpdateEmailAddress
{
    /**Update the primary email address of passed module record*/
    public static function updateEmailAddress($attrtbiutes)
    {
        $bean = BeanFactory::getBean($attrtbiutes['module']);
        $bean->retrieve_by_string_fields(
            ['id' => $attrtbiutes['id']]
        );
        $bean->email1 = $attrtbiutes['email'];
		return $bean->save();
    }
}
