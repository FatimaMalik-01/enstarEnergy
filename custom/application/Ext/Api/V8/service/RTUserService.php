<?php
class  RTUserService 
{
	/**Check if user is enable*/
	static function checkUserEnable($user)
	{
        require 'custom/include/License/CRMAssistantOutfittersLicense.php';
        $CRMAssistantOutfittersLicense = new \CRMAssistantOutfittersLicense();
		return $CRMAssistantOutfittersLicense::isValid($user->getData()->getId());
	}
}
