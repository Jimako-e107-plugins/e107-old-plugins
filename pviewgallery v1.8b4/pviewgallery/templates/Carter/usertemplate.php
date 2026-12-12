<?php
/*
+---------------------------------------------------------------+
|        e107 website system
|        http://e107.org
|
|        PView Gallery by R.F. Carter
|        ronald.fuchs@hhweb.de
+---------------------------------------------------------------+
*/

// Include pview.class
require_once(e_PLUGIN."pviewgallery/pview.class.php");
require_once(e_HANDLER."avatar_handler.php");

// Include special template language file
require_once(e_PLUGIN."pviewgallery/templates/Galleriffic1/language/".e_LANGUAGE.".php");

class UserTemplate {

function getContent() {
// returns the gallery content
$PView = new PView;
$Template = new Template;
$pv_Appl = $PView -> getAppl();
global $applImages;
global $tp;
$applImages = $PView->getApplImages(); // trigger only, no return!

// Javascript source for DHTML
// Standard
$JS = "<script src = 'pview.js' type='text/javascript'></script>";

// Template
if (file_exists(e_PLUGIN . "pviewgallery/templates/".$PView -> getPView_config("template")."/template.js")){
	$template_JS = "<script src = '".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/template.js' type='text/javascript'></script>";
}

// Enhanced Gallery Start Page ---------------------------------------------------------------------
// don't forget to include your css styles in theme.css
if (($pv_Appl[0] == "gallery" && $pv_Appl[1] == "0" && $PView->getPView_config("start_page")=="advanced" && $_GET['gallery'] <>"classic") || $_GET['gallery'] == "adv") {
	// prepare list order
	$listArray = $PView->getFrontpageArray();
	$PView->getStatistic_Totals(); // trigger only, no return!
	
	$AG = "<table style='width:98%;'>";
	foreach ($listArray as $key => $dataset) {
		$elementArray = explode("|",$dataset);
		if ($elementArray[1]){
			$AG.= "<tr><td class='fborder' style='padding:2px;'>".$Template->getModuleContent($key)."</td></tr>";
		}
	}
	$AG.= "</table>";

	return $AG;
}

// Main Gallery Layout (Classic) -------------------------------------------------------------------
// also used in advanced mode with: pviewgallery.php?gallery=classic for gallery handling!
// don't forget to include your css styles in theme.css
if (($pv_Appl[0] == "gallery" && $pv_Appl[1] == "0" && $PView->getPView_config("start_page")=="classic") OR ($pv_Appl[0] == "gallery" && $_GET['gallery'] == "classic")) {
	//PERMISSION!!!
	if ($PView -> getPermission("gallery",0,"View")) {
		$MG.= "<table cellspacing='0px' style='width:100%;'>";
		$MG.= "<tr><td class='newsheader' style='text-align:left; padding-bottom:5px;'>{pv_MainGalleryName}</td><td class='newsheader' style='text-align:right; padding-right:5px;'>{pv_MainGalleryMenu}</td></tr>";
		//$MG.= "<tr><td colspan='2' class='forumheader'><span class='smalltext'>".LAN_GALLERY_3.": {pv_RootalbumCount}</span></td></tr>";
		$MG.= "{pv_RootAlbums}";
		$MG.= "</table><br/>";
	}
	// List of Category/User View (1st col) and Usergalleries (2nd col)
	if ($PView -> getPView_config("member_galleries") OR (ADMIN && $PView -> getPView_config("admin_Mode"))) {
		$LV_usergalleries = $PView -> getPView_config("usergallery_name");
	}
	$LV = "<table cellspacing='5px' style='width:100%;'>";
	$LV.= "<tr><td class='forumheader'>".LAN_GALLERY_14."</td>";
	if ($LV_usergalleries) {
		$LV.= "<td class='forumheader'>".$LV_usergalleries." ({pv_UserGalleryCount})<div style='float:right; text-align:right;'>{pv_UserGalleryMenu}</div></td></tr>";
	} else {
		$LV.= "<td class='forumheader'>&nbsp;</td></tr>";
	}
	$LV.= "<tr><td style='padding-top:5px; width:50%;'>";
	$LV.= "<table  style='width:100%'>";
	$LV.= "<tr><td style='padding:5px;'><a href='pviewgallery.php?cat=list'>".LAN_GALLERY_15.":</a><br/><span class='smalltext'>".LAN_GALLERY_17."</span></td></tr>";
	$LV.= "<tr><td style='padding:5px;'><a href='pviewgallery.php?user=list'>".LAN_GALLERY_16.":</a><br/><span class='smalltext'>".LAN_GALLERY_18."</span></td></tr>";	
	$LV.= "</table>";
	$LV.= "</td><td style='padding-top:5px; width:50%;'>";
	if ($LV_usergalleries) {
		if ($PView -> getUserGalleryCount()) {
			$LV.= "<table style='width:100%;'>";
			$LV.= "{pv_UserGalleries}";
			$LV.= "</table>";
		}
		if (!$PView -> getUserGalleryCount()) {
			$LV.= "<div class='smalltext' style='padding:10px;'>".LAN_TMP_GALL_01."</div>";
		}		
	} else {
		$LV.= "&nbsp;";
	}
	$LV.= "</td></tr>";
	$LV.= "</table><br/>";
		
	return $MG.$LV;
}
// User Gallery Layout -------------------------------------------------------------------
// don't forget to include your css styles in theme.css
if ($pv_Appl[0] == "gallery" && $pv_Appl[1] <> "0") {
	// redirect to gallery startpage if gallery not exist
	if (!$PView -> getExist("gallery",$pv_Appl[1])) { 
		header("location:" . e_PLUGIN . "pviewgallery/pviewgallery.php");
	}
	//PERMISSION!!!
	if ($PView -> getPermission("gallery",$pv_Appl[1],"View")) {
		$UG.= "<table cellspacing='0px' style='width:100%;'>";
		$UG.= "<tr><td class='newsheader' style='text-align:left; padding-bottom:5px;'>{pv_MainGalleryName}</td><td class='newsheader' style='text-align:right; padding-right:5px;'>{pv_MainGalleryMenu}</td></tr>";
		//$UG.= "<tr><td colspan='2' class='forumheader'><span class='smalltext'>".LAN_GALLERY_3.": {pv_RootalbumCount}</span></td></tr>";
		$UG.= "{pv_RootAlbums}";
		$UG.= "</table><br/>";

		return $UG;
	}
	return $PView -> getNoPerm("gallery"); // forbidden action
}

// Album Layout -------------------------------------------------------------------
// don't forget to include your css styles in theme.css
if ($pv_Appl[0] == "album") {
	// redirect to gallery startpage if album not exist
	if (!$PView -> getAlbumData($pv_Appl[1])) { 
		header("location:" . e_PLUGIN . "pviewgallery/pviewgallery.php");
	}
	//PERMISSION!!!
	if ($PView -> getPermission("album",$pv_Appl[1],"View")) {
		$albumData = $PView -> getAlbumData($pv_Appl[1]);
		$ALBUM = "<table cellspacing='0px' style='width:100%;'>";
		$ALBUM.= "<tr><td class='newsheader'>{pv_AlbumName} <span class='smalltext'>(".LAN_ALBUM_1.": {pv_AlbumImageCount} / ".LAN_ALBUM_2.": {pv_SubAlbumCount})</span></td><td class='newsheader' style='text-align:right; padding-right:5px; padding-bottom:5px;'>{pv_AlbumMenu}</td></tr>";
		$ALBUM.= "<tr><td colspan='2' class='summary' style='padding: 10px 0px;'>".$tp -> toHTML($albumData['description'])."</td></tr>";
		$ALBUM.= "<tr><td>&nbsp;</td></tr>";
        $ALBUM.= "{pv_SubAlbums}";
		$ALBUM.= "<tr><td colspan='2' class='forumheader'>".LAN_ALBUM_1.":</td></tr><tr><td colspan='2'><table style='width:100%'>";
		$ALBUM.= "{pv_AlbumImages}";
		$ALBUM.= "</table><br /></td></tr>";
		$ALBUM.= "<tr style='height:30px;'><td colspan='2' style='text-align:center; padding:10px; border-top: 1px solid #ccc;'>{pv_Pages}</td></tr>";
		$ALBUM.= "</table>";

		return $ALBUM;
	}
	return $PView -> getNoPerm("album"); // forbidden action
}

// Image Layout -------------------------------------------------------------------
// don't forget to include your css styles in theme.css
if ($pv_Appl[0] ==  "image") {
	// redirect to gallery startpage if image not exist
	if (!$PView -> getImageData($pv_Appl[1])) { 
		header("location:" . e_PLUGIN . "pviewgallery/pviewgallery.php");
		exit;
	}

	//PERMISSION!!!
	if ($PView -> getPermission("image",$pv_Appl[1],"View")) {
		if ($PView -> getPermission("config","permComment","")) {
			// save comment and redirect to image
			if ($_POST['submit'] == LAN_IMAGE_40) {
				$PView -> setImageComment($_POST['appl']);
				header("location:".$PView -> getLink('cancel'));
				exit;
			}
			// delete comment after confirmation
			if ($_GET['deletecomment'] && ADMIN) {
				if ($_GET['confirm'] == 1) {
					$PView -> deleteComment($_GET['deletecomment']);
					header("location:".$PView -> getLink('cancel'));
					exit;
				}
				return $PView -> getDelConfirm(LAN_IMAGE_41." ".$_GET['deletecomment']);
			}
		}
		$IMG.= "<table cellspacing='0px' style='width:98%;'>";
		$IMG.= "<tr><td class='newsheader'>{pv_ImageName}</td><td class='newsheader' style='text-align:right; padding-right:5px;'>{pv_ImageMenu}</td></tr>";
	    $IMG.= "<tr><td>&nbsp;</td></tr>";		
        $IMG.= "<tr><td colspan='2' border='0'>{pv_NavMenu}</td></tr>";
        // attention: in this template the image will displayed with the NavMenu function!
		//$IMG.= "<tr><td colspan='2' style='text-align:center;'>";
        //$IMG.= "<table style='width:100%;'><tr>";
        //$IMG.= "<td style='width:15%; vertical-align:middle; text-align:left;'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/prev.png' border='0px'></td>";
        //$IMG.= "<td style='width:70%; text-align:center;'><div style='padding-top:20px; padding-bottom:20px;><a href='javascript:showImage();'><img class='bol_image' src='".$PView -> getResizePath($pv_Appl[1])."' /></a></div></td>";
        //)$IMG.= "<td style='width:15%; vertical-align:middle; text-align:right;'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/next.png' border='0px'></td>";
        //$IMG.= "</tr></table>";
        //$IMG.= "</td></tr>";
        //$IMG.= "<div style='padding-top:20px; padding-bottom:20px;><a href='javascript:showImage();'><img class='bol_image' src='".$PView -> getResizePath($pv_Appl[1])."' /></a></div></td></tr>";
		$IMG.= "<tr><td colspan='2'><table cellspacing='0px' style='width:98%;' class='fborder'><tr><td><table width='85%'>{pv_ImageData}</table></td></tr></table><br /></td></tr>";
		if ($PView -> getPView_config("Comments")) {
			$IMG.= "<tr><td class='forumheader' style='border-right:0px;'>".LAN_IMAGE_4." <span class='smalltext'>( {pv_CommentCount} )</span></td><td class='forumheader' style='text-align:right; padding-right:5px; border-left:0px;'>{pv_AddComment}</td></tr>";
			$IMG.= "<tr><td colspan='2' style='text-align:center;'>{pv_Comments}</td></tr>";
		}
		$IMG.= "</table>";

		return $JS.$template_JS.$IMG;
	}
	return $PView -> getNoPerm("image"); // forbidden action

}

// Userimages Layout -------------------------------------------------------------------
// don't forget to include your css styles in theme.css
if ($pv_Appl[0] == "user" && $pv_Appl[1] <> "list") {
	// redirect to gallery startpage if user not exist
	$userData = $PView -> getUserData($pv_Appl[1]);
	if ($userData['user_class'] == '255') { 
		header("location:" . e_PLUGIN . "pviewgallery/pviewgallery.php");
		exit;
	}
	
	$UIMG.= "<table cellspacing='0px' style='width:100%;'>";
	$UIMG.= "<tr><td class='newsheader'>{pv_UserName} <span class='smalltext'>(".LAN_ALBUM_1.": {pv_UserImageCount})</span></td><td class='newsheader' style='text-align:right; padding-right:5px; padding-bottom:5px;''>{pv_UserMenu}</td></tr>";
	$UIMG.= "<tr><td>&nbsp;</td></tr>";
    $UIMG.= "<tr><td colspan='2' class='forumheader'>".LAN_ALBUM_1.":</td></tr><tr><td colspan='2'><table style='width:100%'>";
	$UIMG.= "{pv_UserImages}";
	$UIMG.= "</table><br /></td></tr>";
	$UIMG.= "<tr style='height:30px;'><td colspan='2' style='text-align:center; padding:10px; border-top: 1px solid #ccc;'>{pv_Pages}</td></tr>";
	$UIMG.= "</table>";
	
	return $UIMG;
}
if ($pv_Appl[0] == "user" && $pv_Appl[1] == "list") {
	// message, if no user uploaded images
	if (!strip_tags($tmpList = $Template->getAllUsers())){
		$LUIMG.= "<div style='padding:10px;'><p>".LAN_GALLERY_19."</p>";
		$LUIMG.= "<p><a href='pviewgallery.php'>".LAN_ACTION_8."</a></p>";
		$LUIMG.= "</div>";
	}else {
		$LUIMG.= $tmpList;
	}
	return $LUIMG;
}

// Category Layout -------------------------------------------------------------------
// don't forget to include your css styles in theme.css
if ($pv_Appl[0] == "cat" && $pv_Appl[1] <> "list") {
	// redirect to gallery startpage if category not exist
	$catArray = $PView -> getCatArray();
	if (!array_key_exists($pv_Appl[1],$catArray)) {
		header("location:" . e_PLUGIN . "pviewgallery/pviewgallery.php");
		exit;
	}
	
	$CATIMG.= "<table cellspacing='0px' style='width:100%;'>";
	$CATIMG.= "<tr><td class='newsheader'>{pv_CatName} <span class='smalltext'>(".LAN_ALBUM_1.": {pv_CatImageCount})</span></td><td class='newsheader' style='text-align:right; padding-right:5px; padding-bottom:5px;'>{pv_CatMenu}</td></tr>";
	$CATIMG.= "<tr><td>&nbsp;</td></tr>";
    $CATIMG.= "<tr><td colspan='2' class='forumheader'>".LAN_ALBUM_1.":</td></tr><tr><td colspan='2'><table style='width:100%'>";
	$CATIMG.= "{pv_CatImages}";
	$CATIMG.= "</table><br /></td></tr>";
	$CATIMG.= "<tr style='height:30px;'><td colspan='2' style='text-align:center; padding:10px; border-top: 1px solid #ccc;'>{pv_Pages}</td></tr>";
	$CATIMG.= "</table>";
	
	return $CATIMG;
}
if ($pv_Appl[0] == "cat" && $pv_Appl[1] == "list") {
	$catArray = $PView -> getCatArray();
	// message, if no categories
	if (!count($catArray)){
		$LCATIMG.= "<div style='padding:10px;'><p>".LAN_GALLERY_11."</p>";
		$LCATIMG.= "<p><a href='pviewgallery.php'>".LAN_ACTION_8."</a></p>";
		$LCATIMG.= "</div>";
	} else {
		$LCATIMG.= "{pv_CatList}";
	}
	
	return $LCATIMG;
}
}

function getNavMenu() {
// returns navigation menu for image view
	$PView = new PView;
	$Appl = $PView -> getAppl();
	$page = 1;

	global $applImages;
	$imagesData = $PView->sortApplImages($applImages);
	
	foreach($imagesData as $key => $dataset){
		if ($dataset['imageId'] == $Appl[1]){
			$currImage = $key;
		}
	}
	//back to list
	$currImageData = $PView->getImageData($Appl[1]);
	while ($PView->getPView_config("pics_per_page")*$page < $currImage + 1){
		$page++;
	}
	if (isset($_GET['view'])) {
		$view = $_GET['view'];
	}else{
		$view = "";
	}
	switch ($view) {
		case "cat":
			$backTo = "cat=".$currImageData['cat']."&amp;page=".$page;
			$linkText = LAN_IMAGE_51;
		break;
		case "user":
			$backTo = "user=".$currImageData['uploaderUserId']."&amp;page=".$page;
			$linkText = LAN_IMAGE_52;
		break;		
		case "album":
			$backTo = "album=".$currImageData['albumId']."&amp;page=".$page;
			$linkText = LAN_IMAGE_8;
		break;
		case "":
			// default for call from menu or a direct link
			$backTo = "album=".$currImageData['albumId']."&amp;page=".$page;
			$linkText = LAN_IMAGE_8;
		break;		
	}

	//first image
	$imageFirst = $imagesData[0]['imageId'];

	//last image
	$imageLast = $imagesData[count($imagesData) - 1]['imageId'];
	//previous image
	$imagePrev = $imagesData[$currImage - 1]['imageId'];
	//next image
	$imageNext = $imagesData[$currImage + 1]['imageId'];

	$NavMenu = "<table border='0' cellspacing='0' width='100%'><tr>";
	$NavMenu.= "<td width='35%' style='text-align:right;'><a href='pviewgallery.php?image=".$imageFirst."&amp;view=".$view."'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/start_resize.png' border='0px' title='".LAN_IMAGE_29."' /></a></td>";
	$NavMenu.= "<td width='10%' style='text-align:center;'>";
	if ($imagePrev) {
		$NavMenu.= "<a href='pviewgallery.php?image=".$imagePrev."&amp;view=".$view."'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/prev_resize.png' border='0px' title='".LAN_IMAGE_6."' /></a>";
	}
	$NavMenu.= "&nbsp;</td>";
	$NavMenu.= "<td width='10%' style='text-align:center;'><a href='pviewgallery.php?".$backTo."'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/back_resize.png' border='0px' title='".$linkText."' /></a></td>";
	$NavMenu.= "<td width='10%' style='text-align:center;'>";
	if ($imageNext) {
		$NavMenu.= "<a href='pviewgallery.php?image=".$imageNext."&amp;view=".$view."'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/next_resize.png' border='0px' title='".LAN_IMAGE_7."' /></a>";
	}
	$NavMenu.= "&nbsp;</td>";
	$NavMenu.= "<td width='35%' style='text-align:left;'><a href='pviewgallery.php?image=".$imageLast."&amp;view=".$view."'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/end_resize.png' border='0px' title='".LAN_IMAGE_30."' /></a></td>";
	$NavMenu.= "</tr>";
    // Attention: The image with the two large arrows are included here!!!
    $NavMenu.= "<tr><td colspan='5'>";
    $NavMenu.= "<table style='width:100%;'><tr>";
    $NavMenu.= "<td style='width:15%; vertical-align:middle; text-align:left;'>";
    if ($imagePrev) {
        $NavMenu.= "<a href='pviewgallery.php?image=".$imagePrev."&amp;view=".$view."'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/prev.png' border='0px'></a>";
    }
    $NavMenu.= "</td>";
    $NavMenu.= "<td style='width:70%; text-align:center;'><div style='padding-top:20px; padding-bottom:20px;'><a href='".$PView -> getOrigPath($Appl[1])."' rel='lightbox' title='".$PView->getImageName($Appl[1])."'><img class='bol_image' src='".$PView -> getResizePath($Appl[1])."' /></a></div></td>";
    //$NavMenu.= "<td style='width:70%; text-align:center;'><div style='padding-top:20px; padding-bottom:20px;'><a href='javascript:showImage();'><img class='bol_image' src='".$PView -> getResizePath($Appl[1])."' /></a></div></td>";
    $NavMenu.= "<td style='width:15%; vertical-align:middle; text-align:right;'>";
    if ($imageNext) {
        $NavMenu.= "<a href='pviewgallery.php?image=".$imageNext."&amp;view=".$view."'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/next.png' border='0px'></a>";
    }
    $NavMenu.= "</td>";
    $NavMenu.= "</tr></table>";    
    $NavMenu.= "</td></tr>";
    $NavMenu.= "</table>";
	return $NavMenu;
}

function getComments() {
// returns 3 div tags: comment_show, comment_edit, comment_preview
	$PView = new PView;
	$Template = new Template;
	global $tp;
	global $pref;
	global $sql;
	
	$Comments_perPage = $PView -> getPView_config("comments_per_page");
	$Count = 0;
	$out_HTML = "";
	$hiddenFields = "<input type='hidden' name='appl' id='appl' value='ADD' />";
	$formText = "";
	$PreviewComment = $tp -> toDB($_POST['pview_comment']);
	if (!$PreviewComment) {
		$sql->db_Select("pview_comment", "commentText", "WHERE commentId='$_GET[comment]'", "nowhere");
		list($PreviewComment) = $sql -> db_Fetch();
	}
	$Comments = $PView -> getCommentsData();
	$CommentCount = $PView -> getCommentsCount();
	if ($_GET['page']) {
		$page = $_GET['page'];
	}
	if ($_GET['view']) {
		$view = "&view=".$_GET['view'];
	}	
	$Pages = ceil($CommentCount/$Comments_perPage);
	if (!$page or $page > $Pages) {
		$page = 1;
	}
	if ($page < $Pages) {
		$moreComments = "<a href='pviewgallery.php?image=".$_GET['image']."&page=".strval($page+1).$view."'>".LAN_IMAGE_34."</a>";
	}
	
	// Show Comments
	$out_HTML.= "<div name='comment_show' id='comment_show'";
	if ($_POST['submit'] == LAN_IMAGE_38 OR $_GET['comment']) {
		$out_HTML.= " style='display:none;'";
	}
	$out_HTML.= ">";
	if (!$CommentCount) {
		$out_HTML.= "<div style='padding:10px;'>".LAN_IMAGE_28."</div>";
	} else {
		$out_HTML.= "<table cellspacing='0px' style='width:100%;'>";
		foreach ($Comments as $dataset) {
			// table with all comments, observe pagelimit
			if ($Count >= ($page - 1) * $Comments_perPage && $Count < $page * $Comments_perPage) {
			$User = $PView -> getUserData($dataset['commente107userId']);
			$out_HTML.= "<tr><td style='padding-top:10px;'><span class='smalltext'>".$User['user_name']."&nbsp;".LAN_IMAGE_26."&nbsp;".date('d.m.Y',$dataset['commentDate']).":</span></td><td style='text-align:right; padding-top:10px; padding-right:5px;'>";
			if ($dataset['commente107userId'] == USERID OR ADMIN) {
				$out_HTML.= $Template -> getButton_editComment($dataset['commentId']);
			}
			$out_HTML.= "</td></tr><tr><td colspan='2' style='padding-bottom:5px; border-bottom: 1px solid #ccc;'>".$tp -> post_toHTML($dataset['commentText'], true)."</td></tr>";
			}
			$Count++;
		}
		$out_HTML.= "<tr><td colspan='2' style='text-align:right'>".$moreComments."</td></tr>";
		$out_HTML.= "</table>";
	}
	$out_HTML.= "</div>";
	
	// preview Comment
	$out_HTML.= "<a name='a_preview' id='a_preview'></a><center><div name='comment_preview' id='comment_preview' style='padding-top:10px; width:100%; text-align:left; display:block;'>";
	if ($_POST['submit'] == LAN_IMAGE_38 OR $_GET['comment']) {
		$out_HTML.= $tp -> post_toHTML($PreviewComment,TRUE);
		$formText = $tp -> toForm($PreviewComment);
		$hiddenFields = $PView -> getHiddenFields();
	}
	$out_HTML.= "</div></center>";
	
	// add, edit Comments	
	$out_HTML.= "<script type=\"text/javascript\">
				function frmVerify() {
					if(document.getElementById('pview_comment').value == \"\") {
						alert('".LAN_IMAGE_39."');
						return false;
					}
				}
		</script>";

	if ($_POST['submit'] == LAN_IMAGE_38 OR $_GET['comment']) {
		$out_HTML.= "<div style='text-align:center; display:block;' name='comment_edit' id='comment_edit'>";
	} else {
		$out_HTML.= "<div style='text-align:center; display:none;' name='comment_edit' id='comment_edit'>";
	}
	$out_HTML.= "<form id='dataform' method='post' action='".$PView -> getLink('submit')."' onsubmit='return frmVerify()'>\n";
	$out_HTML.= $hiddenFields;
	$out_HTML.= "<div style='padding-top:20px; padding-bottom:5px;' class='smalltext'>".LAN_IMAGE_25."</div>";
	$out_HTML.= "<table>";
	if ($pref['wysiwyg'] && !$PView -> getPView_config('Comment_simple')) {
		require_once(e_HANDLER . "tiny_mce/wysiwyg.php");
	} else {
		require_once(e_HANDLER."ren_help.php");
	}
	if (!$pref['wysiwyg']) {
		$insertjs = "rows='10' onselect='storeCaret(this);' onclick='storeCaret(this);' onkeyup='storeCaret(this);'";
	} else {
		$insertjs = "rows='25' ";
		if ($PView -> getPView_config('Comment_simple')) {
			$insertjs = "rows='10' ";
		}
	}
	$out_HTML.= "<tr><td style=widht:100%;'>";
	$out_HTML.= "<textarea class='tbox' id='pview_comment' name='pview_comment' cols='90' ".$insertjs.">".$formText."</textarea><br />";
	if (!$pref['wysiwyg'] && !$PView -> getPView_config('Comment_simple')) {
		$out_HTML.= "<input id='helpb' class='helpbox' type='text' size='100' name='helpb'/>";
		$out_HTML.= "<br />".display_help("helpb");
	}
	$out_HTML.= "</td></tr></table>";

	$out_HTML.= "<input style='margin:10px;' class='button' type='submit' name='submit' value='".LAN_IMAGE_38."' />";
	$out_HTML.= "<input style='margin:10px;' class='button' type='submit' name='submit' value='".LAN_IMAGE_40."' />";
	if (ADMIN && $_GET['comment']) {
		$out_HTML.= "<input style='margin:10px;' class='button' type='button' name='delete' value='".LAN_IMAGE_42."' onclick='window.location.href = \"".e_SELF."?".e_QUERY."&deletecomment=".$_GET['comment']."\";'/>";
	}
	$out_HTML.= "<input style='margin:10px;' class='button' type='button' name='cancel' value='".LAN_IMAGE_27."' onclick='window.location.href = \"".$PView -> getLink('cancel')."\";'/>";
	
	$out_HTML.= "</form></div>";

	return $out_HTML;
}

function getAllImages() {
// returns imagegrid for album, category and user view
	$PView = new PView;
    $Template = new Template;
	global $tp;
	
	$pv_Appl = $PView -> getAppl();
	$ImageData = array();
	
// prepare album-handling
	if ($pv_Appl[0] == "album"){
		$ImageCount = $PView -> getAlbumImageCount();
		$details = $PView->getPView_config("album_details");
		$message = LAN_ALBUM_9;
	}
// prepare category-handling
	if ($pv_Appl[0] == "cat"){
		$ImageCount = $PView -> getCatImageCount($pv_Appl[1]);
		$details = $PView->getPView_config("cat_details");
		$message = LAN_GALLERY_12;
	}	
// prepare userimage-handling
	if ($pv_Appl[0] == "user"){
		$ImageCount = $PView -> getUserImageCount($pv_Appl[1]);
		$details = $PView->getPView_config("user_details");
		$message = LAN_GALLERY_13;
	}
	
	global $applImages;
	$ImageData = $PView->sortApplImages($applImages);
	$showDetails = explode("|",$details);
	
	if ($ImageCount) {
		$cols = $PView -> getPView_config("pics_per_row");
		$pics = $PView -> getPView_config("pics_per_page");
		$picCount = 0;
		$colwidth = floor(100/$cols);
		if ($_GET['page']) {
			$page = $_GET['page'];
		}
		$Pages = ceil($ImageCount/$pics);
		if (!$page or $page > $Pages) {
			$page = 1;
		}
		
		$out_AllImages = "<tr>";
		foreach ($ImageData as $dataset) {
			//PERMISSION!!!
			if ($PView -> getPermission("image",$dataset['imageId'],"View")) {
				// insert images line by line, observe pagelimit
				if ($colCount == $cols) {
					$out_AllImages.= "</tr><tr>";
					$colCount = 0;
				}
				if ($picCount >= ($page - 1) * $pics && $picCount < $page * $pics) {
					$thumb = $PView -> getThumbPath($dataset['imageId']);
					$resize = $PView -> getResizePath($dataset['imageId']);
					if ($PView->getPView_config("seo_links")){
						$seo = "&amp;name=".$dataset['name'];
					} else {
						$seo = "";
					}
					
					$out_AllImages.= "<td style='vertical-align:top;width:".$colwidth."%; border:0px; padding:5px; ".$Template->getThumbPosition()."'>";
					
                    // call ImageLink
                    $out_AllImages.= $this ->getImageLink($pv_Appl[0],$dataset,"thumb","resize","pview_gal");

					foreach($showDetails as $detail){
						
						switch($detail){
							case "name":
							$out_AllImages.= "<br/><span class='smalltext'><b>".$tp -> toHTML($dataset['name'])."</b></span>";
							break;
							case "descr":
							$out_AllImages.= "<br/><span class='smalltext'>".$tp -> toHTML($dataset['description'])."</span>";
							break;
							case "user":
							$userData = $PView->getUserData($dataset['uploaderUserId']);
							// LINK Check: link to show all images of user
							if ($PView->getPView_config("details_link")){
								$out_AllImages.= "<br/><a href='pviewgallery.php?user=".$dataset['uploaderUserId']."'><span class='smalltext'>".$tp -> toHTML($userData['user_name'])."</span></a>";
							}else{
								$out_AllImages.= "<br/><span class='smalltext'>".$tp -> toHTML($userData['user_name'])."</span>";
							}
							break;
							case "cat":
							if ($catData = $PView -> getCatData($dataset['cat'])){
								$catName = $catData['name'];
							} else {
								$catName = LAN_IMAGE_46;
							}							
							// LINK Check: Link to show all images of category
							if ($PView->getPView_config("details_link") && $dataset['cat']){
								$out_AllImages.= "<br/><a href='pviewgallery.php?cat=".$dataset['cat']."'><span class='smalltext'>".LAN_IMAGE_45.": ".$tp -> toHTML($catName)."</span></a>";
							}else{
								$out_AllImages.= "<br/><span class='smalltext'>".LAN_IMAGE_45.": ".$tp -> toHTML($catName)."</span>";
							}
							break;
							case "date":
							$out_AllImages.= "<br/><span class='smalltext'>".$tp -> toHTML(date('d.m.Y',$dataset['uploadDate']))."</span>";
							break;
							case "gal":
							$albumData = $PView->getAlbumData($dataset['albumId']);
							// LINK Check: link to show gallery
							if ($PView->getPView_config("details_link")){
								$out_AllImages.= "<br/><a href='pviewgallery.php?gallery=".$albumData['galleryId']."'><span class='smalltext'>".$tp -> toHTML($PView->getGalleryName($albumData['galleryId']))."</span></a>";
							}else{
								$out_AllImages.= "<br/><span class='smalltext'>".$tp -> toHTML($PView->getGalleryName($albumData['galleryId']))."</span>";
							}
							break;
							case "album":
							// LINK Check: link to show all images of album
							if ($PView->getPView_config("details_link")){
								$out_AllImages.= "<br/><a href='pviewgallery.php?album=".$dataset['albumId']."'><span class='smalltext'>".$tp -> toHTML($PView->getAlbumName($dataset['albumId']))."</span></a>";
							}else{
								$out_AllImages.= "<br/><span class='smalltext'>".$tp -> toHTML($PView->getAlbumName($dataset['albumId']))."</span>";
							}
							break;
							case "edit":
							//PERMISSION!!!
							if ($PView -> getPermission("album",$dataset['sendImage'],"Edit")) {
								$out_AllImages.= "<br/><a href='pview_actions.php?image=".$dataset['imageId']."&amp;action=edit'><span class='smalltext'>".LAN_IMAGE_2."</span></a>";
							}
							break;
							case "send":
							//PERMISSION!!!
							if (($PView -> getPView_config("email") && $dataset['sendImage']) OR (ADMIN && $PView -> getPView_config("admin_Mode"))){
								if ($PView -> getPermission("config","permEmail","")) {
									$out_AllImages.= "<br/><a href='".e_BASE."email.php?plugin:pviewgallery.".$dataset['imageId']."'><span class='smalltext'>".LAN_IMAGE_48_1."</span></a>";
								}
							}
							break;
							case "comm":
							if ($PView->getPView_config("Comments")){
								$out_AllImages.= "<br /><span class='smalltext'>".LAN_IMAGE_4.": ".$PView -> getCommentsCount($dataset['imageId'])."</span>";
							}							
							break;	
							case "rating":
							if ($PView->getPView_config("Rating")){
								$ratingData = $PView -> getRatingData($dataset['imageId']);
								$out_AllImages.= "<br /><span class='smalltext'>".LAN_IMAGE_3.": ".round($ratingData['value'],1)." (".$ratingData['count'].")</span>";
							}
							break;	
							case "views":
							$out_AllImages.= "<br/><span class='smalltext'>".LAN_IMAGE_16.": ".$tp -> toHTML($dataset['views'])." ".LAN_IMAGE_17."</span>";
							break;																			
						}			
					}
					$out_AllImages.= "</td>";		
					$colCount++;
				}
				$picCount++;
			}
		}
		// fill row with empty cells
		while ($colCount < $cols) {
			$out_AllImages.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
			$colCount++;
		}
		$out_AllImages.= "</tr>";
		return $out_AllImages;
	}
	return "<div style='padding:10px;'>".$message."</div>";
}

function getAlbumMenu() {
// returns menu for album view
	$PView = new PView;
	$Appl = $PView -> getAppl();
	$AlbumMenu.= "<form action='".e_SELF."?".e_QUERY."' method='post'>";
	
	// ViewerSort
	if ($PView->getPView_config("viewer_sort")){
		$AlbumMenu.= LAN_ALBUM_19.": ".$PView->getSortBox("album",1);
	}	
	// PERMISSION!!!
	if ($PView -> getPermission("album",$Appl[1],"CreateAlbum")) {
		$AlbumMenu.= " <a href='".e_PLUGIN."pviewgallery/pview_actions.php?album=".$Appl[1]."&amp;action=newalbum'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/pv_insert_gray.gif' border='0px'alt='".LAN_ALBUM_6."' title='".LAN_ALBUM_6."'></a>";
	}
    
 	// button to nominate image for featured pictures
	if ($PView -> getPView_config("Nominate") OR (ADMIN && $PView -> getPView_config("admin_Mode"))){
		if ($PView -> checkNomLimit("album")) {
			if ($PView -> getPermission("config","permNominate","")) {
				if ($PView->getAlbumNom($Appl[1])) {
					$AlbumMenu.= " <img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/nominate.png' border='0px'alt='".LAN_ALBUM_21."' title='".LAN_ALBUM_21."'>";
				}else {
					$AlbumMenu.= " <a href='".e_PLUGIN."pviewgallery/pview_actions.php?view=".$_GET['view']."&amp;nomalbum=".$Appl[1]."'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/nominate.png' border='0px'alt='".LAN_ALBUM_20."' title='".LAN_ALBUM_20."'></a>";
				}	
			}			
		}
	}
    
	// PERMISSION!!!
	if ($PView -> getPermission("album",$Appl[1],"Edit")) {
		$AlbumMenu.= " <a href='".e_PLUGIN."pviewgallery/pview_actions.php?album=".$Appl[1]."&amp;action=edit'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/pv_edit_gray.gif' border='0px'alt='".LAN_ALBUM_7."' title='".LAN_ALBUM_7."'></a>";
	}
	// PERMISSION!!!
	if ($PView -> getPermission("album",$Appl[1],"Upload")) {
		$AlbumMenu.= " <a href='".e_PLUGIN."pviewgallery/pview_actions.php?album=".$Appl[1]."&amp;action=upload'><img src='".e_PLUGIN."pviewgallery/templates/".$PView -> getPView_config("template")."/images/pv_upload_gray.gif' border='0px'alt='".LAN_ALBUM_8."' title='".LAN_ALBUM_8."'></a>";
	}

	$AlbumMenu.= "</form>";
	return $AlbumMenu;
}
	
function getImageLink($view,$imageData,$thumb_size,$img_size,$group){
// returns image incl. links as specified for gallery pages	

// $view: backlink (album, user, cat) only used for pview
// $imageData: Array
// $thumb_size: size (thumb,resize,original) of shown image (link)
// $img_size: size (thumb,resize,original) of shown image (destination)
// $group: group to built galleries in javascripts

	$PView = new PView;	
	
    // prepare seo optimization
	if ($PView->getPView_config("seo_links")){
		$seo = "&amp;name=".$imageData['name'];
	} else {
		$seo = "";
	}
    // prepare view for backlink
	if ($view) {
		$view = "&amp;view=".$view;
	} else {
		$view = "&amp;view=album";
	}
    // prepare scripttype for gallery use only
	if ($PView -> getPView_config("img_Link_gal_extJS")) {
		$script = $PView -> getPView_config("img_Link_extJS");
	} else {
		$script = "noscript";
	}    
	
	switch ($thumb_size) {
		case "thumb":
		$thumb = $PView -> getThumbPath($imageData['imageId']);
		break;
		case "resize":
		$thumb = $PView -> getResizePath($imageData['imageId']);
		break;
		case "original":
		$thumb = $PView -> getOrigPath($imageData['imageId']);
		break;		
		default:
		$thumb = $PView -> getThumbPath($imageData['imageId']);
	}
	switch ($img_size) {
		case "thumb":
		$image = $PView -> getThumbPath($imageData['imageId']);
		break;
		case "resize":
		$image = $PView -> getResizePath($imageData['imageId']);
		break;
		case "original":
		$image = $PView -> getOrigPath($imageData['imageId']);
		break;		
		default:
		$image = $PView -> getResizePath($imageData['imageId']);
	}	
	
	switch ($script) {
		case "noscript":
		// image will open in pviewgallery
		$anchor_start = "<a href='pviewgallery.php?image=".$imageData['imageId'].$view.$seo."'>";
		$anchor_end = "</a>";
		break;
		case "lightbox":
		// image will open in lightbox group
		$anchor_start = "<a href='".$image."' rel='lightbox[".$group."]' title='".$imageData['name']."'>";
		$anchor_end = "</a>";
		break;
		case "lightbox26":
		// image will open in lightbox group
		$anchor_start = "<a href='".$image."' rel='lightbox[".$group."]' title='".$imageData['name']."'>";
		$anchor_end = "</a>";
		break;		
		case "highslide":
		// image will open in highslide gallery group (incl. slideshow)
		if ($PView -> getPView_config('img_Link_extJS_pview')) {
			// if pview scripts used, special option can be activated!!!
			$anchor_start = "<a href='".$image."'  class='highslide' onclick=\"return hs.expand(this,".$group.")\" title='".$imageData['name']."'>";
			$anchor_end = "</a>";			
		} else {
			// eHighslide plugin compatible
			$anchor_start = "<a href='".$image."'  class='highslide' onclick='return hs.expand(this)' title='".$imageData['name']."'>";
			$anchor_end = "</a>";			
		}
		break;	
		case "shadowbox":
		// image will open in shadowbox group
		$anchor_start = "<a href='".$image."' rel='shadowbox[".$group."]' title='".$imageData['name']."'>";
		$anchor_end = "</a>";
		break;		
	}

	$imageLink = $anchor_start;
	$imageLink.= "<img class='bol_image' src='".$thumb."' title='".$imageData['name']."' height='100px' width='100px'>";
	$imageLink.= $anchor_end;
	
	return $imageLink;
}

function getAllAlbums($typ) {
// returns all albums for gallery and subalbum view
	$PView = new PView;
    global $g1;
    $Template = new Template;
	global $tp;
	
	if ($typ == "root"){
		$AllAlbumData = $PView -> getRootAlbumData();
	} else {
		if (!$PView -> getSubAlbumsCount()) { return ""; }// exit if no subalbums
		$AllAlbumData = $PView -> getSubAlbumData();	
	}

	$cols = $PView -> getPView_config("gal_cols");
	$colwidth = floor(100/$cols);
	$details = $PView->getPView_config("gal_details");
	$showDetails = explode("|",$details);
	$thumbPos = $Template->getThumbPosition();
	
	$out_AllAlbums = "<tr><td colspan='2' style='padding-top:5px;'><table style='width:100%; border:0px;'><tr>";
	foreach ($AllAlbumData as $dataset) {
		//PERMISSION!!!
		if ($PView -> getPermission("album",$dataset['albumId'],"View")) {
			if ($count+1 > $cols) {
				$out_AllAlbums .= "<tr>";
				$count = 0;
			}
			$out_AllAlbums .= "<td style='vertical-align:top;width:".$colwidth."%;'><table style='width:100%;'>";
			if (array_search("name",$showDetails) !== FALSE && array_search("info",$showDetails) !== FALSE) {
				// name and info in a row
				$out_AllAlbums .= "<tr><td class='forumheader' colspan='2' style='".$thumbPos."'><a href='pviewgallery.php?album=".$dataset['albumId']."'>". $tp -> toHTML($dataset['name'])."</a> <span class='smalltext'>(".LAN_ALBUM_1.": ".$PView -> getAlbumImageCount($dataset['albumId'])." / ".LAN_ALBUM_2.": ".$PView -> getSubAlbumsCount($dataset['albumId']).")</span></td></tr>";
			} else {
				if (array_search("name",$showDetails) !== FALSE) {
					// name only
					$out_AllAlbums .= "<tr><td class='forumheader' colspan='2' style='".$thumbPos."'><a href='pviewgallery.php?album=".$dataset['albumId']."'>". $tp -> toHTML($dataset['name'])."</a></td></tr>";
				}				
			}
			if (array_search("descr",$showDetails) === FALSE) {
				// thumb without description
				$out_AllAlbums .= "<tr style='height:90px;'><td colspan='2' style='".$thumbPos."'><a href='pviewgallery.php?album=".$dataset['albumId']."'><img class='bol_image' height='100px' width='100px' src='".$PView -> getAlbumImage($dataset['albumId'])."' title='".$dataset['name']."'></a>&nbsp;";
				if (array_search("name",$showDetails) === FALSE && array_search("info",$showDetails) !== FALSE) {
					$out_AllAlbums .= "<br><span class='smalltext'>(".LAN_ALBUM_1.": ".$PView -> getAlbumImageCount($dataset['albumId'])." / ".LAN_ALBUM_2.": ".$PView -> getSubAlbumsCount($dataset['albumId']).")</span>";
				}
				if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("album",$dataset['albumId'],"Edit")) {
					$out_AllAlbums .= "<div style='padding-top:5px;'><a href='pview_actions.php?album=".$dataset['albumId']."&action=edit'>".LAN_ALBUM_7."</a></div>";
				}				
				$out_AllAlbums .= "</td></tr></table></td>";
			} else {
				// thumb with description
				$out_AllAlbums .= "<tr style='height:90px;'><td style='width:150px;'><a href='pviewgallery.php?album=".$dataset['albumId']."'><img class='bol_image' height='100px' width='100px' src='".$PView -> getAlbumImage($dataset['albumId'])."' title='".$dataset['name']."'></a>";
				$out_AllAlbums .= "<span class='smalltext'>".$tp -> toHTML($dataset['description'])."&nbsp;</span>";
				if (array_search("name",$showDetails) === FALSE && array_search("info",$showDetails) !== FALSE) {
					$out_AllAlbums .= "<br><span class='smalltext'>(".LAN_ALBUM_1.": ".$PView -> getAlbumImageCount($dataset['albumId'])." / ".LAN_ALBUM_2.": ".$PView -> getSubAlbumsCount($dataset['albumId']).")</span>";
				}
				if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("album",$dataset['albumId'],"Edit")) {
					$out_AllAlbums .= "<div style='padding-top:5px;'><a href='pview_actions.php?album=".$dataset['albumId']."&action=edit'>".LAN_ALBUM_7."</a></div>";
				}			
				$out_AllAlbums .= "</td></tr></table></td>";				
			}
			if ($count+1 == $cols) {
				$out_AllAlbums .= "</tr>";
			}
			$count++;
		}
	}
	
	$out_AllAlbums .= "</table></td></tr>";
	if (!strip_tags($out_AllAlbums)) {
	$out_AllAlbums = "<tr><td colspan='2' style='padding:10px;'>".LAN_GALLERY_4."</td></tr>";
	}
return $out_AllAlbums;
}

function getAllCats() {
// returns a list of all categories	
	$PView = new PView;
    global $g1;
	global $tp;
	$catArray = $PView -> getCatArray();
	$catArrayEdv = array();
	// add catimagescount for further sorting
	foreach ($catArray as $key=>$dataset){
		$catArrayEdv[$key]=$PView->getCatImageCount($key);
	}
	// sort list, cat with most images first
	arsort($catArrayEdv);

	$catList.= "<table style='width:100%;'>";
	foreach($catArrayEdv as $key=>$dataset){
		$catData = $PView->getCatData($key);
		$catImageCount = $PView->getCatImageCount($key);
        $catList.= "<tr><td colspan = '2' style='border: 0px; padding-bottom:8px; padding-left:5px;'><div class='newsheader'>".$catData['name']."</div></td></tr>";
        $catList.= "<tr><td class='forumheader'>".$catImageCount."&nbsp;".LAN_ALBUM_1."</td>";
		$catList.= "<td class='forumheader'>".LAN_MENU_1;

		if ($catData['icon']){
			$icon = "<img class='bol_image' height='100px' width='100px' src='".e_IMAGE."icons/".$catData['icon']."'>";
		} else {
			$icon = "&nbsp;";
		}
		$catList.= "</td></tr><tr><td width='20%' style='padding-bottom:10px; padding-top:4px; text-align:center;vertical-align:top;'>";
		// icon
		if ($catImageCount){
			$catList.= "<a href='pviewgallery.php?cat=".$key."'>";
			$catList.= $icon;
			$catList.= "</a>";
		} else{
			$catList.= $icon;
		}
			
		$catList.= "</td><td width='80%' style='padding-bottom:10px;'>";
        $catList.= $this -> getLatestCatImages($key);
        if ($catImageCount) {
            $catList.= "<p style='padding-top:10px;'><a href='pviewgallery.php?cat=".$key."'>".LAN_TMP_GALL_06."</a></p>";
        }
        // description
		$catList.= "<p class='smalltext'>".$tp -> toHTML($catData['description'])."</p>";
		$catList.= "</td></tr>";
	}
	
	$catList.= "</table>";
	
	return $catList;
}

function getAllUsers(){
// returns a list of all useres, they uploaded images
	$PView = new PView;
	$Appl = $PView -> getAppl();
	$u_SQL =& new db;
	$userArray = array();
	$u_SQL -> db_Select("user", "user_id","", "nowhere");
	while($userTmp = $u_SQL -> db_Fetch()) {
		if ($userImagesCount = $PView->getUserImageCount($userTmp['user_id'])){
			$userArray[$userTmp['user_id']] = $userImagesCount;
		}
	}
	arsort($userArray);
	
	$userList.= "<table width='100%'>";
	foreach ($userArray as $key=>$dataset) {
		$userData = $PView->getUserData($key);
		if ($pv_galName = $PView -> getGalleryName($key)) {
			$pv_galInfo = "<a href='pviewgallery.php?gallery=".$key."'>".LAN_PVIEW_SC_3." ".$pv_galName."</a>";
		} else {
			$pv_galInfo = LAN_PVIEW_SC_2;
		}
		$userList.= "<tr><td colspan = '2' style='border: 0px; padding-bottom:8px; padding-left:5px;'><div class='newsheader'>".$userData['user_name']."</div>";
		$userList.= "<span class='smalltext'>(".$dataset."&nbsp;".LAN_ALBUM_1." , ".$pv_galInfo.")</span></td></tr>";
		$userList.= "<tr><td width='25%' class='forumheader'>".LAN_TMP_GALL_04."</td>";
		$userList.= "<td width='75%' class='forumheader'>".LAN_MENU_1."</td></tr>";
		$userList.= "<tr><td width='25%' style='vertical-align:top;padding-top:4px;'>";
		$userList.= "<a href='".e_BASE."user.php?id.".$key."'>";
		if ($userimage = $userData['user_image']){
			$userList.= "<img class='bol_image' height='100px' width='100px' src='".avatar($userimage)."' />";
		} else {
			$userList.= "<img src='";
			$userList.= SITEURLBASE.e_PLUGIN_ABS."pviewgallery/templates/".$PView -> getPView_config("template")."/images/profile.png";
			$userList.= "' alt='".LAN_IMAGE_53."' title='".LAN_IMAGE_53."' style='padding:5px;' />";
		}
		$userList.= "</a>";
		$userList.= "</td><td width='75%'>";
		$userList.= $this -> getLatestuserImages($key);
		$userList.= "<p style='padding-top:10px;'><a href='pviewgallery.php?user=".$key."'>".LAN_TMP_GALL_05."</a></p>";
		$userList.= "<p class='smalltext' style='padding-top:10px;'>".$userData['user_signature']."</p>";
		$userList.= "</td></tr>";
	}
	$userList.= "</table>";	
	
	return $userList;
}

function getLatestCatImages($catId) {
// returns latest Images by selected user in one row
    global $sql;
    global $g1;
    $PView = new PView;
    $pv_Images = array();
    $pv_arg = "WHERE cat='".$catId."' ORDER BY uploadDate DESC";
    $sql->db_Select("pview_image","*",$pv_arg,"nowhere");
    while ($pv_Image = $sql -> db_Fetch()) {
    	// PERMISSION!!!
    	if ($PView -> getPermission("image",$pv_Image['imageId'],"View")){
    		array_push ($pv_Images, $pv_Image);
    	}
    }
    $outHtml = "<table width=100%><tr><td>";
	foreach ($pv_Images as $dataset) {
        $pv_thumb = $PView -> getThumbPath($dataset['imageId']);
        $pv_resize = $PView -> getresizePath($dataset['imageId']);
        $outHtml.= "<div style='float:left; margin:2px;'>";
        $outHtml.= $this ->getImageLink("cat",$dataset,"thumb","resize","pview_cat");
        $outHtml.= "</div>";
        if ($counter++ >=4) {break;} //value = number of listed images - 1
    }
    $outHtml.= "</td></tr></table>";
   return $outHtml;
}

function getLatestuserImages($userId) {
// returns latest Images by selected user in one row
    global $sql;
    global $g1;
    $PView = new PView;
    $pv_Images = array();
    $pv_arg = "WHERE uploaderUserId='".$userId."' ORDER BY uploadDate DESC";
    $sql->db_Select("pview_image","*",$pv_arg,"nowhere");
    while ($pv_Image = $sql -> db_Fetch()) {
    	// PERMISSION!!!
    	if ($PView -> getPermission("image",$pv_Image['imageId'],"View")){
    		array_push ($pv_Images, $pv_Image);
    	}
    }
    $outHtml = "<table width=100%><tr><td>";
    foreach ($pv_Images as $dataset) {
        $pv_thumb = $PView -> getThumbPath($dataset['imageId']);
        $pv_resize = $PView -> getresizePath($dataset['imageId']);
        $outHtml.= "<div style='float:left; margin:2px;'>";
        $outHtml.= $this ->getImageLink("user",$dataset,"thumb","resize","pview_user");
        $outHtml.= "</div>";
        if ($counter++ >=4) {break;} //value = number of listed images - 1
    }
    $outHtml.= "</td></tr></table>";
   return $outHtml;
}

function getStat_Album() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
    global $g1;
	$elementArray = explode("|",$PView->getPView_config("stat_album"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("gal_details");
	$showDetails = explode("|",$details);
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_177."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_21.LAN_GALLERY_22;
	if ($elementArray[2] == "1") {
		$row.= $elementArray[1].LAN_GALLERY_23;
		$statAlbums = $PView->getStatistic_Albums("latest");
	} else {
		$row.= $elementArray[1].LAN_GALLERY_24;
		$statAlbums = $PView->getStatistic_Albums("random");
	}
	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// album grid

	$row.= "<tr>";
	foreach ($statAlbums as $dataset) {

		// insert albums line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($albumCount < $elementCount) {
			$thumb = $PView -> getThumbPath($dataset['imageId']);
			
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'><a href='pviewgallery.php?album=".$dataset['albumId']."'><img class='bol_image' height='100px' width='100px' src='".$PView -> getAlbumImage($dataset['albumId'])."' title='".$dataset['name']."' /></a>";
			
			if (array_search("name",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>". $tp -> toHTML($dataset['name'])."</span>";
			}

			if (array_search("info",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>".LAN_ALBUM_1.": ".$PView -> getAlbumImageCount($dataset['albumId'])." / ".LAN_ALBUM_2.": ".$PView -> getSubAlbumsCount($dataset['albumId'])."</span>";
			}

			if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("album",$dataset['albumId'],"Edit")) {
					$row.= "<div style='padding-top:5px;'><a href='pview_actions.php?album=".$dataset['albumId']."&action=edit'>".LAN_ALBUM_7."</a></div>";
				}
			$row.= "</td>";		
			$colCount++;
		}
		$albumCount++;

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";


	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getStat_Cat() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
    global $g1;
	$elementArray = explode("|",$PView->getPView_config("stat_cat"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("cat_details");
	$showDetails = explode("|",$details);
	$statCats = $PView->getStatistic_Cats();
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_178."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_25.count($statCats)." ".LAN_ADMIN_62.". ".LAN_GALLERY_22;
	$row.= $elementArray[1]." ".LAN_ADMIN_62;
	

	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// album grid

	$row.= "<tr>";
	foreach ($statCats as $dataset) {

		// insert categories line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($albumCount < $elementCount) {
			$thumb = $PView -> getThumbPath($dataset['imageId']);
					
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border:0px; padding:5px; ".$Template->getThumbPosition()."'><a href='pviewgallery.php?cat=".$dataset['catId']."'><img class='bol_image' height='100px' width='100px' src='".e_IMAGE."icons/".$dataset['icon']."' title='".$dataset['name']."' />";
			$row.= "</a>";
			$row.= "<br /><span class='smalltext'>". $tp -> toHTML($dataset['name']);
			$row.= "<br />".LAN_ALBUM_1.": ".$PView -> getCatImageCount($dataset['catId'])."</span>";

			$row.= "</td>";		
			$colCount++;
		}
		$albumCount++;

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";


	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getStat_Comm() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
    global $g1;
	global $ImageSort;
	global $applImages;
	$elementArray = explode("|",$PView->getPView_config("stat_comm"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("album_details");
	$showDetails = explode("|",$details);
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_179."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_30.LAN_GALLERY_22;
	$row.= $elementArray[1]." ".LAN_ALBUM_1;
	
	$ImageSort = "commentscount";
	$statImgComm = $PView->sortApplImages($applImages,"DESC");

	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// album grid

	$row.= "<tr>";
	foreach ($statImgComm as $dataset) {

		// insert albums line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($albumCount < $elementCount && $dataset['commentscount']) {
			$thumb = $PView -> getThumbPath($dataset['imageId']);
			
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'>".$this ->getImageLink("album",$dataset,"thumb","resize","pview_gal");
			
			if (array_search("name",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>". $tp -> toHTML($dataset['name'])."</span>";
			}
			
			// commentscount is shown always
			$row.= "<br /><span class='smalltext'>".LAN_ADMIN_179.": ".$PView->getCommentsCount($dataset['imageId'])."</span>";

			if (array_search("rating",$showDetails) !== FALSE) {
				$ratingData = $PView->getRatingData($dataset['imageId']);
				$row.= "<br /><span class='smalltext'>".LAN_IMAGE_3.": ".round($ratingData['value'],1)." (".$ratingData['count'].")</span>";
			}
			
			if (array_search("user",$showDetails) !== FALSE) {
				$userData = $PView->getUserData($dataset['uploaderUserId']);
				if ($PView->getPView_config("details_link")){
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": <a href='pviewgallery.php?user=".$dataset['uploaderUserId']."'>".$tp -> toHTML($userData['user_name'])."</span></a>";
				} else {
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": ".$tp -> toHTML($userData['user_name'])."</span>";
				}
				
			}
			if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("image",$dataset['imageId'],"Edit")) {
					$row.= "<div style='padding-top:5px;'><a href='pview_actions.php?image=".$dataset['imageId']."&action=edit'>".LAN_IMAGE_2."</a></div>";
				}
			$row.= "</td>";		
			$colCount++;
		}
		$albumCount++;

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";


	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getStat_FeatureAlbum() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $tp;
    global $g1;
	$elementArray = explode("|",$PView->getPView_config("stat_FeatureAlbum"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("gal_details");
	$showDetails = explode("|",$details);
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_230."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_42.LAN_GALLERY_22;
	
	$FeatureAlbums = $PView->getListAlbumsData("feature");	

	$row.= $elementArray[1]." ".LAN_ALBUM_3;

	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// album grid

	$row.= "<tr>";
	foreach ($FeatureAlbums as $dataset) {

		// insert albums line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($imgCount < $elementCount) {
			$thumb = $PView -> getAlbumImage($dataset['albumId']);
			
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'><a href='".e_PLUGIN."pviewgallery/pviewgallery.php?album=".$dataset['albumId']."'>";
			$row.= "<img class='bol_image' height='100px' width='100px' title='".$dataset['name']."' src='".$thumb."' />";
			$row.= "</a>";
			if (array_search("name",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>". $tp -> toHTML($dataset['name'])."</span>";
			}

			if (array_search("info",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>".LAN_ALBUM_1.": ".$PView -> getAlbumImageCount($dataset['albumId'])." / ".LAN_ALBUM_2.": ".$PView -> getSubAlbumsCount($dataset['albumId'])."</span>";
			}

			if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("album",$dataset['albumId'],"Edit")) {
					$row.= "<div style='padding-top:5px;'><a href='pview_actions.php?album=".$dataset['albumId']."&action=edit'>".LAN_ALBUM_7."</a></div>";
			}
			$row.= "</td>";		
			$colCount++;
			$imgCount++;
		}
		

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";


	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getStat_FeatureImg() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $tp;
	$elementArray = explode("|",$PView->getPView_config("stat_FeatureImg"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("album_details");
	$showDetails = explode("|",$details);
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_229."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_41.LAN_GALLERY_22;
	
	$FeatureImgs = $PView->getListImagesData("feature");	
	$statImg = $FeatureImgs;

	$row.= $elementArray[1]." ".LAN_ALBUM_1;

	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// image grid

	$row.= "<tr>";
	foreach ($statImg as $dataset) {

		// insert images line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($imgCount < $elementCount) {
			$thumb = $PView -> getThumbPath($dataset['imageId']);
			
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'>".$this ->getImageLink("album",$dataset,"thumb","resize","pview_gal");
			
			if (array_search("name",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>". $tp -> toHTML($dataset['name'])."</span>";
			}
			
			// album will shown always
			$row.= "<br /><span class='smalltext'>".LAN_ADMIN_53.": <a href='pviewgallery.php?album=".$dataset['albumId']."'>".$PView->getAlbumName($dataset['albumId'])."</a></span>";

			if (array_search("date",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>".LAN_IMAGE_14.": ".date('d.m.Y',$dataset['uploadDate'])."</span>";
			}
			
			if (array_search("rating",$showDetails) !== FALSE) {
				$ratingData = $PView->getRatingData($dataset['imageId']);
				$row.= "<br /><span class='smalltext'>".LAN_IMAGE_3.": ".round($ratingData['value'],1)." (".$ratingData['count'].")</span>";
			}
			// views is shown always
			$row.= "<br /><span class='smalltext'>".LAN_IMAGE_16.": ".$dataset['views']." ".LAN_IMAGE_17."</span>";
					
			if (array_search("user",$showDetails) !== FALSE) {
				$userData = $PView->getUserData($dataset['uploaderUserId']);
				if ($PView->getPView_config("details_link")){
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": <a href='pviewgallery.php?user=".$dataset['uploaderUserId']."'>".$tp -> toHTML($userData['user_name'])."</span></a>";
				} else {
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": ".$tp -> toHTML($userData['user_name'])."</span>";
				}
				
			}
			if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("image",$dataset['imageId'],"Edit")) {
					$row.= "<div style='padding-top:5px;'><a href='pview_actions.php?image=".$dataset['imageId']."&action=edit'>".LAN_IMAGE_2."</a></div>";
				}
			$row.= "</td>";		
			$colCount++;
			$imgCount++;
		}
		

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";


	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getStat_Img() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
	global $ImageSort;
    global $g1;
	$elementArray = explode("|",$PView->getPView_config("stat_img"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("album_details");
	$showDetails = explode("|",$details);
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_180."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_27.LAN_GALLERY_22;
	
	$ImageSort = "uploadDate";
	global $applImages;
	$statImg = $PView->sortApplImages($applImages,"DESC");	
	
	if ($elementArray[2] == "1") {
		$row.= $elementArray[1].LAN_GALLERY_28;
	} else {
		$row.= $elementArray[1].LAN_GALLERY_29;
		shuffle($statImg);
	}

	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// album grid

	$row.= "<tr>";
	foreach ($statImg as $dataset) {

		// insert albums line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($imgCount < $elementCount) {
			$thumb = $PView -> getThumbPath($dataset['imageId']);
			
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'>".$this ->getImageLink("album",$dataset,"thumb","resize","pview_gal");
			
			if (array_search("name",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>". $tp -> toHTML($dataset['name'])."</span>";
			}
			
			// album will shown always
			$row.= "<br /><span class='smalltext'>".LAN_ADMIN_53.": <a href='pviewgallery.php?album=".$dataset['albumId']."'>".$PView->getAlbumName($dataset['albumId'])."</a></span>";

			if (array_search("date",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>".LAN_IMAGE_14.": ".date('d.m.Y',$dataset['uploadDate'])."</span>";
			}
			
			if (array_search("rating",$showDetails) !== FALSE) {
				$ratingData = $PView->getRatingData($dataset['imageId']);
				$row.= "<br /><span class='smalltext'>".LAN_IMAGE_3.": ".round($ratingData['value'],1)." (".$ratingData['count'].")</span>";
			}
					
			if (array_search("user",$showDetails) !== FALSE) {
				$userData = $PView->getUserData($dataset['uploaderUserId']);
				if ($PView->getPView_config("details_link")){
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": <a href='pviewgallery.php?user=".$dataset['uploaderUserId']."'>".$tp -> toHTML($userData['user_name'])."</span></a>";
				} else {
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": ".$tp -> toHTML($userData['user_name'])."</span>";
				}
				
			}
			if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("image",$dataset['imageId'],"Edit")) {
					$row.= "<div style='padding-top:5px;'><a href='pview_actions.php?image=".$dataset['imageId']."&action=edit'>".LAN_IMAGE_2."</a></div>";
				}
			$row.= "</td>";		
			$colCount++;
			$imgCount++;
		}
		

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";


	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getStat_ImgRating() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
	global $ImageSort;
    global $g1;
	$elementArray = explode("|",$PView->getPView_config("stat_imgRating"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("album_details");
	$showDetails = explode("|",$details);
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_181."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_26.LAN_GALLERY_22;
	$row.= $elementArray[1]." ".LAN_ALBUM_1;
	
	$ImageSort = "ratingvalue";
	global $applImages;
	$statImgRating = $PView->sortApplImages($applImages,"DESC");

	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// album grid

	$row.= "<tr>";
	foreach ($statImgRating as $dataset) {

		// insert albums line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($imgCount < $elementCount && $dataset['ratingvalue']) {
			$thumb = $PView -> getThumbPath($dataset['imageId']);
			
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border:0px; padding:5px; ".$Template->getThumbPosition()."'>".$this ->getImageLink("album",$dataset,"thumb","resize","pview_gal");
			
			if (array_search("name",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>". $tp -> toHTML($dataset['name'])."</span>";
			}
			
			// rating is shown always
			$ratingData = $PView->getRatingData($dataset['imageId']);
			$row.= "<br /><span class='smalltext'>".LAN_IMAGE_3.": ".round($ratingData['value'],1)." (".$ratingData['count'].")</span>";
			
			if (array_search("user",$showDetails) !== FALSE) {
				$userData = $PView->getUserData($dataset['uploaderUserId']);
				if ($PView->getPView_config("details_link")){
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": <a href='pviewgallery.php?user=".$dataset['uploaderUserId']."'>".$tp -> toHTML($userData['user_name'])."</span></a>";
				} else {
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": ".$tp -> toHTML($userData['user_name'])."</span>";
				}
			}
			if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("image",$dataset['imageId'],"Edit")) {
					$row.= "<div style='padding-top:5px;'><a href='pview_actions.php?image=".$dataset['imageId']."&action=edit'>".LAN_IMAGE_2."</a></div>";
				}
			$row.= "</td>";		
			$colCount++;
			$imgCount++;
		}
	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";

	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getStat_ImgViews() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
	global $ImageSort;
    global $g1;
	$elementArray = explode("|",$PView->getPView_config("stat_imgViews"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("album_details");
	$showDetails = explode("|",$details);
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_182."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_31.LAN_GALLERY_22;
	$row.= $elementArray[1]." ".LAN_ALBUM_1;
	
	$ImageSort = "views";
	global $applImages;
	$statImgViews = $PView->sortApplImages($applImages,"DESC");

	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// album grid

	$row.= "<tr>";
	foreach ($statImgViews as $dataset) {

		// insert albums line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($imgCount < $elementCount && $dataset['views']) {
			$thumb = $PView -> getThumbPath($dataset['imageId']);
			
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'>".$this ->getImageLink("album",$dataset,"thumb","resize","pview_gal");
			
			if (array_search("name",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>". $tp -> toHTML($dataset['name'])."</span>";
			}
			
			// views is shown always
			$row.= "<br /><span class='smalltext'>".LAN_IMAGE_16.": ".$dataset['views']." ".LAN_IMAGE_17."</span>";
			
			if (array_search("rating",$showDetails) !== FALSE) {
				$ratingData = $PView->getRatingData($dataset['imageId']);
				$row.= "<br /><span class='smalltext'>".LAN_IMAGE_3.": ".round($ratingData['value'],1)." (".$ratingData['count'].")</span>";
			}	
			
			if (array_search("album",$showDetails) !== FALSE) {
				$row.= "<br /><span class='smalltext'>".LAN_ADMIN_53.": <a href='pviewgallery.php?album=".$dataset['albumId']."'>".$PView->getAlbumName($dataset['albumId'])."</a></span>";
			}					
			
			if (array_search("user",$showDetails) !== FALSE) {
				$userData = $PView->getUserData($dataset['uploaderUserId']);
				if ($PView->getPView_config("details_link")){
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": <a href='pviewgallery.php?user=".$dataset['uploaderUserId']."'>".$tp -> toHTML($userData['user_name'])."</span></a>";
				} else {
					$row.= "<br /><span class='smalltext'>".LAN_IMAGE_13.": ".$tp -> toHTML($userData['user_name'])."</span>";
				}
			}
					
			if (array_search("edit",$showDetails) !== FALSE && $PView -> getPermission("image",$dataset['imageId'],"Edit")) {
					$row.= "<div style='padding-top:5px;'><a href='pview_actions.php?image=".$dataset['imageId']."&action=edit'>".LAN_IMAGE_2."</a></div>";
				}
			$row.= "</td>";		
			$colCount++;
			$imgCount++;
		}
		

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";

	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getStat_Uploader() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
    global $g1;
	global $ImageSort;
	$elementArray = explode("|",$PView->getPView_config("stat_Uploader"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("album_details");
	$showDetails = explode("|",$details);
	$statUploader = $PView->getStatistic_Uploader();
	
	//calculate not registered users
	$invalidImgCount = $PView->getNoUserImages();
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_183."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_33;
	if ($invalidImgCount){
		// images by not registered users
		$row.= LAN_GALLERY_34;
	}
	
	$row.= LAN_GALLERY_22;
	$row.= $elementArray[1]." ".LAN_GALLERY_35;
	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// uploader grid

	$row.= "<tr>";
	foreach ($statUploader as $key=>$dataset) {

		$userData = $PView->getUserData($key);
		if ($userimage = $userData['user_image']){
			$avatar= "<img class='bol_image' height='100px' width='100px' src='".avatar($userimage)."' />";
		} else {
			$avatar= "<img class='bol_image' height='100px' width='100px' src='";
			$avatar.= SITEURLBASE.e_PLUGIN_ABS."pviewgallery/templates/".$PView -> getPView_config("template")."/images/profile.png";
			$avatar.= "' alt='".LAN_IMAGE_53."' title='".LAN_IMAGE_53."' />";
		}
		
		// insert uploader line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($uploaderCount < $elementCount) {
			
			$row.= "<td style='vertical-align:top; width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'><a href='".e_BASE."user.php?id.".$key."'>".$avatar."</a>";
			$row.= "<br /><a href='".e_BASE."user.php?id.".$key."'><span class='smalltext'>".$PView -> getUserName($key)."</span></a>";
			$row.= "<br /><a href='pviewgallery.php?user=".$key."'><span class='smalltext'>".$dataset." ".LAN_ALBUM_1."</span></a>";
			$row.= "</td>";		
			$colCount++;
		}
		$uploaderCount++;

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";

	$row.= "</table>";
	$row.= "</td></tr>";	
	
	$row.= "</table>";
	return $row;
}

function getStat_UserComm() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
	global $ImageSort;
    global $g1;
	$elementArray = explode("|",$PView->getPView_config("stat_userComm"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("album_details");
	$showDetails = explode("|",$details);
	$statUserComm = $PView->getStatistic_Comm();
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_184."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_36;
	
	$row.= LAN_GALLERY_22;
	$row.= $elementArray[1]." ".LAN_GALLERY_35;
	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// comment-user grid
	
	$row.= "<tr>";
	foreach ($statUserComm as $key=>$dataset) {
		$userData = $PView->getUserData($key);
		if ($userimage = $userData['user_image']){
			$avatar= "<img class='bol_image' height='100px' width='100px' src='".avatar($userimage)."' />";
		} else {
			$avatar= "<img src='";
			$avatar.= SITEURLBASE.e_PLUGIN_ABS."pviewgallery/templates/".$PView -> getPView_config("template")."/images/profile.png";
			$avatar.= "' alt='".LAN_IMAGE_53."' title='".LAN_IMAGE_53."' class='bol_image' height='100px' width='100px' />";
		}
		
		// insert comment-user line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($uploaderCount < $elementCount) {
			
			$row.= "<td style='vertical-align:top; width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'><a href='".e_BASE."user.php?id.".$key."'>".$avatar."</a>";
			$row.= "<br /><a href='".e_BASE."user.php?id.".$key."'><span class='smalltext'>".$PView -> getUserName($key)."</span></a>";
			$row.= "<br /><span class='smalltext'>".$dataset." ".LAN_IMAGE_4."</span>";
			$row.= "</td>";		
			$colCount++;
		}
		$uploaderCount++;

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";

	$row.= "</table>";
	$row.= "</td></tr>";	
	
	$row.= "</table>";
	return $row;
}

function getStat_Usergals() {
// returns a tableRow for Advanced Frontpage
	$PView = new PView;
    $Template = new Template;
	global $outStat_Totals;
	global $tp;
    global $g1;
	$elementArray = explode("|",$PView->getPView_config("stat_userGals"));
	$cols = $PView -> getPView_config("pics_per_row");
	$colwidth = floor(100/$cols);
	$elementCount = $elementArray[1];
	$details = $PView->getPView_config("gal_details");
	$showDetails = explode("|",$details);
	$statGals = $PView->getStatistic_UserGals();
	
	$row = "<table width=100%><tr><td class='forumheader'>".LAN_ADMIN_3."</td></tr>";
	$row.= "<tr><td style='padding:10px 0px;'>";
	$row.= LAN_GALLERY_25.count($statGals)." ".LAN_GALLERY_38.". ";
	if ($PView -> getPermission("gallery",0,"View")) {
		$row.= LAN_GALLERY_37.". ";
	}
	$row.= LAN_GALLERY_22;
	$row.= $elementArray[1]." ".LAN_GALLERY_38."<br />";
	if ($PView -> getPermission("config","permCreateGallery","")) {
		$row.= LAN_GALLERY_39." <a href='".e_PLUGIN."pviewgallery/pview_actions.php?gallery=0&amp;action=newgallery'>".LAN_GALLERY_40."</a>.";
	}
	$row.= "</td></tr>";
	$row.= "<tr><td><table width=100%>";
	// gallery grid

	$row.= "<tr>";
	foreach ($statGals as $dataset) {

		// insert galleries line by line, observe pagelimit
		if ($colCount == $cols) {
			$row.= "</tr><tr>";
			$colCount = 0;
		}
		if ($galCount < $elementCount) {
			
			$userData = $PView->getUserData($dataset['galleryId']);
			if ($userimage = $userData['user_image']){
				$avatar= "<img class='bol_image' height='100px' width='100px' src='".avatar($userimage)."' />";
			} else {
				$avatar= "<img class='bol_image' height='100px' width='100px' src='";
				$avatar.= SITEURLBASE.e_PLUGIN_ABS."pviewgallery/templates/".$PView -> getPView_config("template")."/images/profile.png";
				$avatar.= "' alt='".LAN_IMAGE_53."' title='".LAN_IMAGE_53."' />";
			}			
			
			$row.= "<td style='vertical-align:top;width:".$colwidth."%; border: 0px; padding:5px; ".$Template->getThumbPosition()."'><a href='pviewgallery.php?gallery=".$dataset['galleryId']."'>".$tp -> toHTML($dataset['name'])."</a>";
			$row.= "<br />".$avatar;
			if ($dataset['galleryId'] == "classic") { // set maingallery username to "Administrator"
				$row.= "<br /><span class='smalltext'>".LAN_GALLERY_32."</span>";
			} else {
				$row.= "<br /><span class='smalltext'>". $tp -> toHTML($PView->getUserName($dataset['galleryId']))."</span>";
			}
			
			
			$galAlbum = $PView->getGalleryAlbums($dataset['galleryId']);
			$row.= "<br /><span class='smalltext'>".LAN_ALBUM_3.": ".count($galAlbum)." / ".LAN_ALBUM_1.": ".$PView -> getGalleryImageCount($dataset['galleryId'])."</span>";

			if ($PView -> getPermission("gallery",$dataset['galleryId'],"Edit")) {
					$row.= "<div style='padding-top:5px;'><a href='pview_actions.php?gallery=".$dataset['galleryId']."&action=edit'>".LAN_GALLERY_6."</a></div>";
				}
			$row.= "</td>";		
			$colCount++;
		}
		$galCount++;

	}
	// fill row with empty cells
	while ($colCount < $cols) {
		$row.= "<td style='width:".$colwidth."%;'>&nbsp;</td>";
		$colCount++;
	}
	$row.= "</tr>";

	$row.= "</table>";
	$row.= "</td></tr>";
	$row.= "</table>";
	return $row;
}

function getUserGalleries() {
// returns all usergalleries for gallery view
	$PView = new PView;
	global $tp;
	$UserGalleryData = $PView -> getAllGalleryData();

	//$out_UserGalleries = "<tr><td>";
	foreach ($UserGalleryData as $dataset) {
		if ($dataset['galleryId']) {
			$UserArray = $PView -> getUserData($dataset['galleryId']);
			$UserName = $UserArray['user_name'];
			//PERMISSION!!!
			if ($PView -> getPermission("gallery",$dataset['galleryId'],"View")) {
				$out_UserGalleries .= "<tr><td style='padding:5px;'><a href='pviewgallery.php?gallery=".$dataset['galleryId']."'>". $tp -> toHTML($dataset['name'])."</a><br/><span class='smalltext'>".LAN_ALBUM_13." ".$UserName."<span> ";
				if (!$dataset['active']) {
					$out_UserGalleries .= LAN_GALLERY_7;
				}
				$out_UserGalleries .= "</td></tr>";
			}
		}
	}
	$out_UserGalleries .= "</td></tr>";
	return $out_UserGalleries;
}

}
//Class UserTemplate End

?>