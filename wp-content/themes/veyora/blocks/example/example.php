<?php
if( isset( $block['data']['preview_image_help'] )  ){
    echo '<img src="'. get_template_directory_uri().$block['data']['preview_image_help'] .'" style="width:100%; height:auto;">';
}else {
?>

<?php } ?>