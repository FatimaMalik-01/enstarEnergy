<link rel="stylesheet" type="text/css" href="{sugar_getjspath file='modules/Connectors/tpls/tabs.css'}" />
<div class="accordion-heading rt_accordion" id="User_head">
   <a href="#license" class="accordion-toggle" data-parent="#config-accordion" data-help-id="" data-toggle="collapse">
      <span>
         <strong>{sugar_translate label="LBL_ENABLED_USERS" module='Home'}:</strong>
      </span>
   </a>
</div>
<div class="accordion-body collapse" id="User_body">
   <div class="accordion-inner">
      <form name="ConfigureTabs" id="ConfigureTabs" method="POST" action="index.php">
         <input type="hidden" id="module" name="module" value="Home">
         <input type="hidden" id="enabled_tabs" name="enabled_tabs" value="">
         <input type="hidden" id="disabled_tabs" name="disabled_tabs" value="">
         <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
               <td><br></td>
            </tr>
            <tr>
               <td colspan='100'>
                  <table border="0" cellspacing="1" cellpadding="1" class="actionsContainer">
                     <tr>
                        <td>
                           <input title="{$APP.LBL_SAVE_BUTTON_TITLE}" accessKey="{$APP.LBL_SAVE_BUTTON_KEY}"
                              class="button primary" onclick="saveUser();" type="button" name="button"
                              value="{$APP.LBL_SAVE_BUTTON_LABEL}">
                           <input title="{$APP.LBL_CANCEL_BUTTON_TITLE}" accessKey="{$APP.LBL_CANCEL_BUTTON_KEY}"
                              class="button" onclick="SUGAR.cancelConfigureTabs();" type="button" name="button"
                              value="{$APP.LBL_CANCEL_BUTTON_LABEL}">
                        </td>
                     </tr>
                  </table>
                  <div class='add_subpanels' style='margin-bottom:5px'>
                     <table id="ConfigureSubPanels" class="themeSettings edit view" style='margin-bottom:0px;'
                        border="0" cellspacing="0" cellpadding="0">
                        <tr>
                           <td scope="row" width="100%" colspan="100">
                              <a class="button" style="cursor: pointer;"
                                 onclick="SUGAR.dragAllToRight();">{sugar_translate label="LBL_ENABLE_ALL_USER" module='Home'}:</a>
                           </td>
                        </tr>
                        <tr>
                           <td width='1%'>
                              <div id="disabled_subpanels_div" class="rt_collasped"></div>
                           </td>
                           <td width='1%'>
                              <div id="enabled_subpanels_div" class="rt_collasped"></div>
                           </td>
                           <td>
                              <div>
                                 <table id="table_boost_license" cellspacing="10" width="100%">
                                    <tr id="tr_enabled_users_count">
                                       <td width="25%">
                                          <b> {sugar_translate label="LBL_ENABLED_USERS" module='Home'}: </b>
                                       </td>
                                       <td width="5%">
                                          <span id="enabled_users_count"
                                             value={$ENABLE_USERS_COUNT}>{$ENABLE_USERS_COUNT}</span>
                                       </td>
                                       <td width="70%">
                                       </td>
                                    </tr>
                                    <tr id="tr_licensed_users_count">
                                       <td width="25%">
                                          <b>{sugar_translate label="LBL_LICENSE_USERS" module='Home'}: </b>
                                       </td>
                                       <td width="5%">
                                          <span id="licensed_users_count">{$licensed_users}</span>
                                       </td>
                                       <td width="70%">
                                       </td>
                                    </tr>
                                 </table>
                              </div>
                           </td>
                        </tr>
                     </table>
                  </div>
                  <table border="0" cellspacing="1" cellpadding="1" class="actionsContainer">
                     <tr>
                        <td>
                           <input title="{$APP.LBL_SAVE_BUTTON_TITLE}" class="button primary"
                              onclick="return saveUser();this.form.action.value='SaveTabs'; " type="button"
                              name="button" value="{$APP.LBL_SAVE_BUTTON_LABEL}">
                           <input title="{$APP.LBL_CANCEL_BUTTON_TITLE}" class="button"
                              onclick="SUGAR.cancelConfigureTabs();" type="button" name="button"
                              value="{$APP.LBL_CANCEL_BUTTON_LABEL}">
                        </td>
                     </tr>
                  </table>
               </td>
            </tr>
         </table>
      </form>
   </div>
</div>
<script type="text/javascript">
   SUGAR.AJAXINPROGRESS = false;
   var enabled_users = {$enabled_users};
   var disabled_users = {$disabled_users};
   var licensed_users = {$licensed_users};
   {literal}
      // render enabledTabsTable according to label in enabled_users
      SUGAR.enabledTabsTable = new YAHOO.SUGAR.DragDropTable(
         "enabled_subpanels_div",
         [{key:"label",  label: SUGAR.language.get("Home","LBL_ENABLED_USERS"), width: 200, sortable: false},
         {key:"user", label:  SUGAR.language.get("Home","LBL_ENABLED_USERS"), hidden:true}],
         new YAHOO.util.LocalDataSource(enabled_users, {
            responseSchema: {
               fields : [{key : "user"}, {key : "label"}]
            }
         }), {
            height: "300px",
            group: ["enabled_subpanels_div", "disabled_subpanels_div"]
         }
      );
      // render disabledTabsTable according to label in disabled_users
      SUGAR.disabledTabsTable = new YAHOO.SUGAR.DragDropTable(
         "disabled_subpanels_div",
         [{key:"label",  label: SUGAR.language.get("Home","LBL_DISABLED_USERS"), width: 200, sortable: false},
         {key:"user", label: SUGAR.language.get("Home","LBL_DISABLED_USERS"), hidden:true}],
         new YAHOO.util.LocalDataSource(disabled_users, {
            responseSchema: {
               fields : [{key : "user"}, {key : "label"}]
            }
         }), {
            height: "300px",
            group: ["enabled_subpanels_div", "disabled_subpanels_div"]
         }
      );
      //update enable user count when mouse enter on enabledTabsTable
      SUGAR.enabledTabsTable.on('mouseenter', function(ev) {
         SUGAR.updateAssistantUserCountHTML();
      });
      //update enable user count when mouse enter on disabledTabsTable
      SUGAR.disabledTabsTable.on('mouseenter', function(ev) {
         SUGAR.updateAssistantUserCountHTML();
      });
      SUGAR.enabledTabsTable.disableEmptyRows = true;
      SUGAR.disabledTabsTable.disableEmptyRows = true;
      SUGAR.enabledTabsTable.addRow({user: "", label: ""});
      SUGAR.disabledTabsTable.addRow({user: "", label: ""});
      SUGAR.enabledTabsTable.render();
      SUGAR.disabledTabsTable.render();
      // update user count
      SUGAR.updateAssistantUserCountHTML = function() {
         SUGAR.enabled_users_count = SUGAR.enabledTabsTable.getRecordSet().getLength() - 1;
         document.getElementById("enabled_users_count").innerHTML = SUGAR.enabled_users_count;
      }
      // drag all disable user to enable user
      SUGAR.dragAllToRight = function() {
         var disabledTable = SUGAR.disabledTabsTable;
         var endLoop = disabledTable.getRecordSet().getLength() - 1;
         var enabled = SUGAR.enabledTabsTable.getRecordSet().getLength() - 1;
         for (var i = 0; i < endLoop; i++) {
            var data = disabledTable.getRecord(i).getData();
            SUGAR.enabledTabsTable.addRow({user: data.user, label: data.label},enabled+i);
         }
         for (var i = 0; i < endLoop; i++) {
            SUGAR.disabledTabsTable.deleteRow(0);
         }
         SUGAR.updateAssistantUserCountHTML();
      }
      // cancel Configure Tabs setting and move to admin page
      SUGAR.cancelConfigureTabs = function() {
         if (SUGAR.AJAXINPROGRESS && SUGAR.AJAXINPROGRESS === true) {
            alert("Ajax in progress.");
            return;
         }
         document.ConfigureTabs.action.value = 'index';
         document.ConfigureTabs.module.value = 'Administration';
         document.ConfigureTabs.submit();
      }
   {/literal}
</script>