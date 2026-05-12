<?php
//example uploadFile($FILES['_img'],array('jpg','gif','jpeg','png'),array(), '/img/tmp/');
$upload= new upload();
class upload
{
	function upload(){}

	function uploadFile($File,$AllowedExtensions,$DeniedExtensions,$UserFilesPath,&$error){
		$Config['UserFilesPath'] = $UserFilesPath;//'/UserFiles/Image/';
		$Config['AllowedExtensions']= $AllowedExtensions;//array('jpg','gif','jpeg','png') ;
		$Config['DeniedExtensions']	= $DeniedExtensions;//array() ;
		$error=0;
	###########################################################################################
	# Check if the file has been correctly uploaded.
	if ( !isset( $File ) || is_null( $File['tmp_name'] ) || $File['name'] == '' ){
		$error = 1;
	}
	if($error==0){
		###########################################################################################
		# Get the posted file.
		$oFile = $File ;
		###########################################################################################
		# Get the uploaded file name and extension.
		$sFileName = $oFile['name'] ;
		$sOriginalFileName = $sFileName ;
		$sExtension = substr( $sFileName, ( strrpos($sFileName, '.') + 1 ) ) ;
		$sExtension = strtolower( $sExtension ) ;
		//$sFileName = md5(microtime()).'.'.$sExtension;// new file name
		###########################################################################################
		# Get the allowed and denied extensions arrays.
		$arAllowed	= $Config['AllowedExtensions'];
		$arDenied	= $Config['DeniedExtensions'];

		###########################################################################################
		# Check if it is an allowed extension.
		if (( count($arAllowed) > 0 && !in_array( $sExtension, $arAllowed ) ) || ( count($arDenied) > 0 && in_array( $sExtension, $arDenied ) ) ){
				$error =2;
		}

		if($error==0){
		$sErrorNumber	= '0' ;
		$sFileUrl		= '';
		####################################################################################################
		# Initializes the counter used to rename the file, if another one with the same name already exists.
		$iCounter = 0 ;
		####################################################################################################
		# The the target directory.
		$sServerDir = $this->GetRootPath() . $Config["UserFilesPath"] ;
			while ( true )
			{
				###########################################################################################
				# Compose the file path.
				$sFilePath = $sServerDir . $sFileName ;
				###########################################################################################
				# If a file with that name already exists.
				if ( is_file( $sFilePath ) )
				{
					$iCounter++ ;
					$sFileName = $this->RemoveExtension_( $sOriginalFileName ) . '(' . $iCounter . ').' . $sExtension ;
					$sErrorNumber = 'File with that name already exists new name is' ;
				}
				else
				{
						move_uploaded_file( $oFile['tmp_name'], $sFilePath ) ;
						if ( is_file( $sFilePath ) )
						{
							$oldumask = umask(0) ;
							chmod( $sFilePath, 0777 ) ;
							umask( $oldumask ) ;
						}
						if($sFileName)	$sFileUrl = str_replace($_SERVER['DOCUMENT_ROOT'],"", $Config["UserFilesPath"] . $sFileName) ;
							return $sFileUrl;
							break ;
						}
				}
			}
	}

	$error = $this->Error3($error,"img");
	}


	function RemoveExtension_( $fileName )
	{
		return substr( $fileName, 0, strrpos( $fileName, '.' ) ) ;
	}

	function GetRootPath()
	{
		/*$sRealPath = realpath( './' ) ;
		$sSelfPath = $_SERVER['PHP_SELF'] ;
		$sSelfPath = substr( $sSelfPath, 0, strrpos( $sSelfPath, '/' ) ) ;
		return $sRealPath;*/
	}
	function Error3($ErrorCode,$type){
		$er = (!empty($ErrorCode))?'toggleBox(\''.$type.'\',1,\'<br>'.constant("ERROR".$type.$ErrorCode).'<br>\');':false;
		return $er;
	}


}
?>
