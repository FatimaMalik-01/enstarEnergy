<script type="text/javascript" src="cache/include/javascript/sugar_grp_yui_widgets.js"></script>
<script type="text/javascript" src="custom/modules/Home/js/rtcaeconfig.js"></script>
{literal}
   <style>
      hr.solid {
         border-top: 3px solid #bbb;
      }

      .rt_accordion {
         background-color: #eee;
         color: #444;
         cursor: pointer;
         padding: 18px;
         width: 100%;
         text-align: left;
         border: none;
         outline: none;
         transition: 0.4s;
      }

      rt_collasped {
         width: 200px !important;
      }
   </style>

{/literal}
<h1>{sugar_translate label='LBL_LICENSE_CONFIGURATION' module='Home'}</h1>
<hr class="solid">
<div class="accordion-group">
   {include file='custom/modules/Home/tpls/rt_ca_validate.tpl'}
   {include file='custom/modules/Home/tpls/rt_ca_configureUser.tpl'}
</div>