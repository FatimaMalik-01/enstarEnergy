   <div class="accordion-heading rt_accordion" id="health_check_head">
      <a href="#license" class="accordion-toggle" data-parent="#config-accordion" data-help-id=""
         data-toggle="collapse">
         <span style="
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 2rem;
        ">
            <strong>{sugar_translate label='LBL_HEALTH_CHECK' module='Home'}</strong>
            <div id="main_circle">
                    <div></div>
                    <div></div>
                </div>
         </span>
      </a>
   </div>
   <div class="accordion-body in" id="health_check_body" style="padding: 1rem;">
      <div class="accordion-inner">
         <span style="
         display: flex;
         justify-content: space-between;
         align-items: center;
         ">
         <h2 style="
        font-size: 25px;
        font-weight: bold;
        margin-left: 1rem;
        ">{sugar_translate label='LBL_MAJOR_DEPENDENCIES' module='Home'} :</h2>
         <button id="recheck" type="button" class="button primary">
               <label for="recheck"
                  onclick="return executeCompatibility();">{sugar_translate label='LBL_RECHECK_LABEL' module='Home'}</button>
         </span>
         {include file='custom/modules/Home/tpls/rt_ca_healthCheck.tpl'}
      </div>
</div>