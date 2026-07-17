{literal}
   <style>
      .cross-circle {
         width: 22px;
         height: 22px;
         border-radius: 50%;
         background-color: red;
         border: 2px solid red;
         position: relative;
      }

      .line {
         position: absolute;
         left: 7%;
         top: 41%;
         width: 1.6rem;
         height: 3px;
         background-color: white;
         transform-origin: center;
      }

      .line.horizontal {
         transform: rotate(45deg);
      }

      .line.vertical {
         transform: rotate(-45deg);
      }

      .check-circle {
         width: 22px;
         height: 22px;
         border-radius: 50%;
         background-color: green;
         border: 2px solid green;
         position: relative;
      }

      .checkmark {
         position: absolute;
         top: -36%;
         left: 4%;
         transform: translate(-50%, -50%);
         width: 9px;
         height: 16px;
         border-bottom: 3px solid white;
         border-right: 3px solid white;
         transform-origin: bottom left;
         transform: rotate(-314deg);
      }

      .record-cell {
         line-height: 3rem
      }

      li span{
         padding-left: 1rem;
      }

      li pre{
         margin: 1rem 2rem;
         color: crimson;
         width: 35%;
      }

      li .connector {
         width: 1rem;
         height: 3rem;
         border-bottom: 1px solid dimgray;
         border-left: 1px solid dimgray;
         margin-top: -6rem;
         margin-bottom: 3.5rem;
         margin-left: 0.5rem;
      }

      li::marker {
         content: "•";
         font-size: 130%; /* or whatever */
         padding-right: 5px;
      }
      .mt-3{
      margin-top: 3rem;
      }
   </style>
{/literal}

<div class="accordion-heading rt_accordion" id="license_config_head">

   <div>
      <div class="record-cell" data-type="text" data-name="license_key_steps" style="font-size:15px;padding: 1rem 0rem;">
         <li id="item_configureTableId">
            <span></span>
            <div class="pull-right" id="configureTableId">
               <div id="circle">
                  <div></div>
                  <div></div>
               </div>
            </div>
         </li>
         <li  id="item_rtcaeconfigId">
            <span></span>
            <div class="pull-right" id="rtcaeconfigId">
               <div id="circle">
                  <div></div>
                  <div></div>
               </div>
         </li>
         <li  id="item_oAuthFileId">
            <span></span>
            <div class="pull-right" id="oAuthFileId">
               <div id="circle">
                  <div></div>
                  <div></div>
               </div>
            </div>
         </li>
         <li  id="item_OAuthClientId">
            <span></span>
            <div class="pull-right" id="OAuthClientId">
               <div id="circle">
                  <div></div>
                  <div></div>
               </div>
            </div>
         </li>
         <br>
      </div>
      <div>
         <h3 style="font-size: large;">{sugar_translate label='LBL_QUERIES' module='Home'}</h3>
         <br>
         <div>
            {sugar_translate label='LBL_KNOWN_ISSUES_LABEL' module='Home'}
            <a href="https://www.rtdynamic.com/crmassistant#/crmassistant/known-issues" target="_blank">link</a>.
         </div>
         <br>
         <div>
            {sugar_translate label='LBL_CONTACT_US_LABEL_1' module='Home'}
            <a href="mailto:product.support@rtdynamic.com" target="_blank">product.support@rtdynamic.com</a>
            {sugar_translate label='LBL_CONTACT_US_LABEL_2' module='Home'}
         </div>
      </div>
   </div>
</div>
{literal}
   <script type="text/javascript">

   var check_redirection ={/literal}"{$check_redirection}"{literal};
   if(check_redirection == "false")
   {
      var validate_acord = document.getElementById('license_config_body');
      validate_acord.classList.remove('collapse');
      validate_acord.classList.add('in');
      var health_acord = document.getElementById('health_check_body');
      health_acord.classList.remove('in');
      health_acord.classList.add('collapse');
   }

    var dependencies = {
       configureTableId : {
           status: false,
           description: "Configuration Table created and working properly"
        },
       rtcaeconfigId : {
           status: false,
           description: "rtcaeconfig.js is loaded successfully"
        },
       oAuthFileId : {
           status: false,
           description: "File required in OAuth is created successfully"
        },
       OAuthClientId : {
           status: false,
           description: "OAuth client is created successfully"
        },
     };

    /*
    This method performs the compatibility checkup step by step
    */
    function executeCompatibility(){
      for (var key in dependencies) {
      removeExceptionBox(key)
      }
      checkRtcaeconfigLoading();
      checkConfigurationTable();
      checkIfOAuthFilesExist();
      checkIfClientExist();
      var check_all=true;
      var index=1;
      for (var key in dependencies) {
      (function() {
       if (dependencies.hasOwnProperty(key)) {
       document.getElementById(key).parentNode.getElementsByTagName('span')[0].innerHTML = dependencies[key].description;
         var element = document.getElementById(key).querySelector('#circle');
         element.style.display='none'
         setTimeout(()=>{element.style.display='block'}, 300*(index++));
         if (dependencies[key].status) {
            addCheckMark(element)
         } else {
            check_all=false;
            addCrossMark(element)
         }
       }
      })();}

        var element = document.getElementById('main_circle');
        element.style.display='none'
        setTimeout(()=>{element.style.display='block'}, 300*(index));
        if(check_all)
        addCheckMark(element)
        else
        addCrossMark(element)

     }

    /*
    This method loads the Script file and aslo initiates the compatibility checkup
    */
    const loadScript = (FILE_URL, async = true, type = "text/javascript") => {
        return new Promise((resolve, reject) => {
        try {
            if(!document.getElementById("rtcaeconfig"))
            {const scriptEle = document.createElement("script");
            scriptEle.id="rtcaeconfig";
            scriptEle.type = type;
            scriptEle.async = async;
            scriptEle.src =FILE_URL;

            scriptEle.addEventListener("load", (ev) => {
                resolve({ status: true });
            });

            scriptEle.addEventListener("error", (ev) => {
               scriptEle.remove();
                reject({
                    status: false,
                    message: SUGAR.language.get('Home','LBL_ERROR_LOADING_SCRIPT') + ` ${FILE_URL}`
                });
            });

            document.body.appendChild(scriptEle);
            }
        } catch (error) {
            reject(error);
        }
    });
    };

    /*
     This method checks if rtcaeconfig.js is loaded or not
   */
    function checkRtcaeconfigLoading(){
        dependencies.rtcaeconfigId.status=true;
         loadScript('custom/modules/Home/js/rtcaeconfig.js').then( data  => {
         if(!data?.status)
          dependencies.rtcaeconfigId.status=false;
        })
        .catch( err => {
       var validate_acord = document.getElementById('health_check_body');
       validate_acord.classList.remove('collapse');
       validate_acord.classList.add('in');
       var health_acord = document.getElementById('license_config_body');
       health_acord.classList.remove('in');
       health_acord.classList.add('collapse');
       var element = document.getElementById("rtcaeconfigId").querySelector('#circle');
       element.style.display='none';
       check_all=false;
       addCrossMark(element)
       var element = document.getElementById('main_circle');
       element.style.display='none'
       addCrossMark(element)
       addExceptionBox("rtcaeconfigId",err.message)
        });
    }
    /*
     This method creates a checkmark on right of provided element
   */
    function addCheckMark(element){
            element?.classList?.add("check-circle");
            element?.children[0]?.classList?.add("checkmark");
            if(element?.children[1])
            element?.children[1]?.classList?.remove("line", "vertical" );
            element?.children[0]?.classList?.remove("line", "horizontal" );
            element?.classList?.remove("cross-circle");
    }
    /*
    This method creates a crossmark on right of provided element
    */
    function addCrossMark(element){
           element?.classList?.add("cross-circle");
           element?.children[0]?.classList?.add("line", "horizontal", );
           element?.children[1]?.classList?.add("line", "vertical", );
           element?.classList?.remove("check-circle");
           element?.children[0]?.classList?.remove("checkmark");
    }

   /*
   This method checks if the configuration table exists and if the collation types match
   */
   function checkConfigurationTable(){
      try{
       var check_table = {/literal}"{$check_table}" {literal}
       var check_collation ={/literal}"{$check_collation}"{literal};
       if( check_table === "1"){
           if(check_collation === "1")
               dependencies.configureTableId.status=true;
           else
               throw({message:SUGAR.language.get("Home","LBL_ERROR_COLLATION") })
       }
       else
       		throw({message:SUGAR.language.get("Home","LBL_ERROR_CONFIGURATION_TABLE") })
      }
      catch(err)
      {
           addExceptionBox("configureTableId",err.message)
      }
    }
   /** Function to cehck oAuth files */
   function checkIfOAuthFilesExist(){
      try{
       var checkFile ={/literal}"{$checkFile}"{literal};
       if( checkFile === "1")
       dependencies.oAuthFileId.status=true;
       else
       throw({message:SUGAR.language.get("Home","LBL_OAUTH_FILES") })
      }
      catch(err)
      {
          addExceptionBox("oAuthFileId",err.message)
      }
    }
   /**Function to check oAuth client */
   function checkIfClientExist(){
      try{
       var OAuthClient ={/literal}"{$OAuthClient}"{literal};
       if( OAuthClient > 0){
           dependencies.OAuthClientId.status=true;
       }else
       throw({message:SUGAR.language.get("Home","LBL_OAUTH_CLIENTS")  })
      }
      catch(err)
      {
           addExceptionBox("OAuthClientId",err.message)
      }
    }
   /*
   This method will append a box below the failed item with the error message
   */
    function addExceptionBox(item,message){
           const node = document.createElement("pre");
           node.id="pre_"+item;
           const textnode = document.createTextNode(message);
           node.appendChild(textnode);
           document.getElementById("item_"+item).appendChild(node);
           document.getElementById(item).classList.add("mt-3");
           const connector = document.createElement("div");
           connector.className = "connector";
           document.getElementById("item_"+item).appendChild(connector);
    }

   /*
   This method will delete  all ecxception boxs below the failed items
   */
    function removeExceptionBox(item){
       if(document.getElementById("pre_"+item)){
           document.getElementById("item_"+item).removeChild( document.getElementById("pre_"+item));
           document.getElementById("item_"+item).removeChild( document.getElementById("item_"+item).querySelector('.connector'));
           document.getElementById("item_"+item).classList.remove("mt-3");
       }
    }

   executeCompatibility()
   </script>
{/literal}
