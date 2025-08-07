<?php

$general = get_option('lp_general');

?>
    <!-- The Modal -->
    <div id="wplegal_modal" class="modal-wplegal">

      <!-- Modal content -->
      <div class="wplegal-modal-content">
        <span class="wplegal-btn-close">&times;</span>
        <a id="inline" href="#data"></a>

        <div id="is_adult_thickbox">
             <div id="data">
               <p>This website contains content suitable for adults only . Please proceed only if you are above your country's legal age limit.</p>
               <a href="#" id="enter_site" style="text-decoration:none;">Yes,I am above my country's legal age limit (Enter)</a>
               <a href="<?php echo $general['leave-url']; ?>" style="text-decoration:none;" id="leave_site">Leave</a>
            </div>
        </div>
      </div>

    </div>

   <script type="text/javascript">
   jQuery(document).ready(function($) {

    // Get the modal
    var modal = document.getElementById('wplegal_modal');

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("wplegal-btn-close")[0];

    window.onload=function(){
        modal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }


    jQuery(window).load(function() {
        if( jQuery(window).width() == 640 ){
            window_width = 629;
        }else
            window_width = jQuery(window).width();

        if( TB_WIDTH > window_width ){
            jQuery("#TB_window").css({marginTop: 0, marginLeft: 0, width: '90%', left: '5%',  top:'10%', height:'80%'});
            jQuery("#TB_ajaxContent, #TB_iframeContent").css({width: 'auto', height:'80%'});
            jQuery("#TB_closeWindowButton").css({fontSize: '1.2em', marginRight: '5px'});
        }
        else{
            jQuery("#TB_window").css({marginLeft: '-' + parseInt((TB_WIDTH / 2),10) + 'px', width: 'auto'});
        }
    });

    //set design to box
    jQuery('#data').css( { 'font-size'   : '0.9em',
                            'margin'     : '5% 1% 10%',
                            'font-weight':  'normal',
                            'line-height':  '2em'
                         } );

    jQuery('#leave_site').css( { 'background-color' : '#e84c3d',
                                 'color'            : '#fff',
                                 'font-size'        : '1em',
                                 'margin'           : '10px 6px 0 0',
                                 'padding'          : '6px 10px',
                                'border-radius'     : '4px',
                                'float'             : 'left'
                            });

    jQuery('#enter_site').css( { 'background-color' : '#000',
                                 'color'            : '#fff',
                                 'font-size'        : '1em',
                                 'margin'           : '10px 6px 0 0',
                                 'padding'          : '6px 10px',
                                 'border-radius'    : '4px',
                                 'float'            : 'left'
                            });

    $('#enter_site').click(function(){
        var path = location.pathname;
        path = path.slice(0,-1);
        $.cookie("is_user_adult", 1, { path: path });
        modal.style.display = "none";
        });
    });
   </script>