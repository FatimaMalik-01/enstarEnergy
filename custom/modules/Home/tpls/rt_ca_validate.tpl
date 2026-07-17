   <div class="accordion-heading rt_accordion" id="license_config_head">
      <a href="#license" class="accordion-toggle" data-parent="#config-accordion" data-help-id=""
         data-toggle="collapse">
         <span>
            <strong>{sugar_translate label='LBL_VALIDATE_KEY' module='Home'}</strong>
         </span>
      </a>
   </div>
   <div class="accordion-body in" id="license_config_body">
      <div class="accordion-inner">
         <h2>{sugar_translate label='LBL_STEPS_TO_LOCATE_KEY_TITLE' module='Home'}</h2>
         {sugar_translate label='LBL_STEPS_TO_LOCATE_KEY' module='Home'}
         <form>
            <label for="outfitters_license_key"
               style="padding-right: 30px;">{sugar_translate label='LBL_LICENSE_KEY' module='Home'}</label>
            <input type="text" style="width: 30%;" id="outfitters_license_key" name="outfitters_license_key"
               value="{$license_key}">
            <span id="outfitters_validating_license" style="display: none"><img
                  src="themes/default/images/img_loading.gif" alt="Loading"></img>
               <h1>{sugar_translate label='LBL_VALIDATING' module='Home'}</h1>
            </span>
            <button id="validate" type="button" class="button primary">
               <label for="validate"
                  onclick="return validateKey();">{sugar_translate label='LBL_VALIDATE_LABEL' module='Home'}</button>
            <span id="outfitters_validation_success" style="display: none"><img src="themes/default/images/yes.gif"
                  alt="Success"></img> {sugar_translate label='LBL_SUCCESS' module='Home'}</span>
         </form>
      </div>
</div>