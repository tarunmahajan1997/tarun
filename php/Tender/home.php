<?php 
session_start();
if (empty($_SESSION['csrf_token'])) {
	$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
}

include_once("validate.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Welcome</title>

    <!-- Bootstrap Core CSS -->
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
	
    <!-- Custom CSS -->
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
	
    <!-- Custom Fonts -->
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <link rel="stylesheet" href="css/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="css/validation.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

<?php
if($_SESSION['db_email']=='' || $_SESSION['db_name']=='' || $_SESSION['db_password']=='')
{
	echo "<script>window.location='logout.php'</script>";
}

if($_SESSION['time']<=time())
{
	echo "<script>window.location='logout.php'</script>";
}
?>
<div id="wrapper">
		<!-- Navigation -->
        <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
            <?php include('includes/header.php'); ?>
<?php
error_reporting(0);
include('includes/connection.php');
session_regenerate_id();
extract($_POST);
$password=$_SESSION['db_password'];
$email=$_SESSION['db_email'];

$var2extra="Testing";
$var3extra="Testing";
$var4extra=12345678910;
$var5extra=12345678910;
$var6extra="12345678";

function _e($str)
{
	echo htmlspecialchars($str,ENT_QUOTES,'UTF-8');
	//echo htmlentities($str,ENT_QUOTES,'UTF-8');
}

if(isset($add_tendor_button))
{
		$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
		$output=validate(mysqli_real_escape_string($link,$_POST['tendor_name']),mysqli_real_escape_string($link,$_POST['tendor_description']),mysqli_real_escape_string($link,$_POST['tendor_state']),mysqli_real_escape_string($link,rtrim($_POST['start_date'])),mysqli_real_escape_string($link,rtrim($_POST['end_date'])),mysqli_real_escape_string($link,rtrim($_POST['end_time'])));
		if($output==0)
		{
			$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character or Wrong Date Format.</span>";
		}
		else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
		{
			$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
		}
		else
		{
			$filename=$_FILES['tendor_file']['name'];
			$path="uploads/$tendor_id/tendor/$filename";
			$filesize=$_FILES['tendor_file']['size'];
			$filetype=$_FILES['tendor_file']['type'];
			$start=strtr($start_date,'/','-');
			$startdate=date("y-m-d",strtotime($start));
			
			$end=strtr($end_date,'/','-');
			$enddate=date("y-m-d",strtotime($end));
			
			$tendor_description=safe($link,$tendor_description);
			$tendor_name=safe($link,$tendor_name);

			$sel4=mysqli_query($link,"select id from add_tendor where id='".mysqli_real_escape_string($link,$tendor_id)."'");
			
			if(mysqli_num_rows($sel4)>0 || is_dir("uploads/$tendor_id/tendor"))
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Please Try Again.</span>";
			}
			else if(substr_count($filename, '.') > 1)
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Only PDF or Zip File of Max Size 80 MB Can be uploaded.</span>";
			}
			else if(($filetype=='application/pdf' || $filetype=='application/x-zip-compressed') && $filesize<83886080)
			{
				mkdir("uploads/$tendor_id/tendor",0777, true);
				$upload=move_uploaded_file($_FILES['tendor_file']['tmp_name'],$path);
				if($upload==true)
				{
				  $insert=mysqli_query($link,"insert into add_tendor (id, tendor_name, tendor_description, tendor_file, tendor_state, tendor_start, tendor_end, timming, expiry_time) values ('".mysqli_real_escape_string($link,$tendor_id)."', '".mysqli_real_escape_string($link,$tendor_name)."', '".mysqli_real_escape_string($link,$tendor_description)."', '".mysqli_real_escape_string($link,$filename)."', '".mysqli_real_escape_string($link,$tendor_state)."',  '".mysqli_real_escape_string($link,$startdate)."', '".mysqli_real_escape_string($link,$enddate)."', now(), '".mysqli_real_escape_string($link,$end_time)."')");  
				
					if($insert==true)
					{
						$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
					   	$insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Tendor Added.</span>"; 
					}
					else
					{
					   $insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";   
					}
				}
				else
				{
				  $insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>File Uploading Error.</span>";  
				}
			}
			else
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Only PDF or Zip File of Max Size 80 MB Can be uploaded.</span>";  
			}
			
		}
		
	
}



if(isset($update_tendor_button))
{
	
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$tend_id1=mysqli_real_escape_string($link,$_GET['tendid']);
	$start=strtr($update_start_date,'/','-');
	$startdate=date("Y-m-d",strtotime($start));
	$end=strtr($update_end_date,'/','-');
	$enddate=date("y-m-d",strtotime($end));
	$file_name=$_FILES['update_tendor_file']['name'];
	$file_size=$_FILES['update_tendor_file']['size'];
	$file_type=$_FILES['update_tendor_file']['type'];
	$update_tendor_description=safe($link,$update_tendor_description);
	$update_tendor_name=safe($link,$update_tendor_name);
	
	$output=validate(mysqli_real_escape_string($link,$_POST['update_tendor_name']),mysqli_real_escape_string($link,$_POST['update_tendor_description']),mysqli_real_escape_string($link,$_POST['update_tendor_state']),mysqli_real_escape_string($link,rtrim($_POST['update_start_date'])),mysqli_real_escape_string($link,rtrim($_POST['update_end_date'])),mysqli_real_escape_string($link,rtrim($_POST['update_expiry_time'])));
	if($output==0)
	{
		$edit_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character or Wrong Date Format.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$edit_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		if($file_name=="")
		{
			$update1=mysqli_query($link,"update add_tendor set tendor_name='".mysqli_real_escape_string($link,$update_tendor_name)."',  tendor_description='".mysqli_real_escape_string($link,$update_tendor_description)."', tendor_state='".mysqli_real_escape_string($link,$update_tendor_state)."', tendor_start='".mysqli_real_escape_string($link,$startdate)."', tendor_end='".mysqli_real_escape_string($link,$enddate)."', expiry_time='".mysqli_real_escape_string($link,$update_expiry_time)."'  where id='".mysqli_real_escape_string($link,$tend_id1)."'");
			if($update1==true)
			{
				$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
				$edit_msg="<img src='images/success.png' width='20px' height='20px'/>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Value Has Been Changed</span>";
			}
		}
		else
		{
			if(($file_type=='application/pdf' || $file_type=='application/x-zip-compressed') && $file_size<83886080)
			{
				$update1=mysqli_query($link,"update add_tendor set tendor_name='".mysqli_real_escape_string($link,$update_tendor_name)."',tendor_description='".mysqli_real_escape_string($link,$update_tendor_description)."',tendor_start='".mysqli_real_escape_string($link,$startdate)."',tendor_end='".mysqli_real_escape_string($link,$enddate)."',tendor_file='".mysqli_real_escape_string($link,$file_name)."', tendor_state='".mysqli_real_escape_string($link,$update_tendor_state)."', expiry_time='".mysqli_real_escape_string($link,$update_expiry_time)."' where id='".mysqli_real_escape_string($link,$tend_id1)."'");
				unlink("uploads/$tend_id1/tendor/$oldfile");
				$upload1=move_uploaded_file($_FILES['update_tendor_file']['tmp_name'],"uploads/$tend_id1/tendor/$file_name");	
				if($update1==true && $upload1==true)
				{
					$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
					$edit_msg="<img src='images/success.png' width='20px' height='20px'/>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Value Has Been Changed</span>";
				}
				else
				{
					$edit_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red; font-weight:bold;'>Error To Change Values;</span>";
				}
			}
			else
			{
				$edit_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red; font-weight:bold;'>Only PDF or Zip File of Max Size 80 MB Can be uploaded.</span>";
			}
		}
	}	
}



if(isset($add_listing_button))
{
		$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
		$tmpname=$_FILES['file_name']['tmp_name'];
		$fname=$_FILES['file_name']['name'];
        $fsize=$_FILES['file_name']['size'];
		$ftype=$_FILES['file_name']['type'];
		$tendid=mysqli_real_escape_string($link,$_GET['tendid']);
		
		
		$output=validate(mysqli_real_escape_string($link,$_POST['listing_name']),mysqli_real_escape_string($link,$var2extra),mysqli_real_escape_string($link,$var3extra),mysqli_real_escape_string($link,$var4extra),mysqli_real_escape_string($link,$var5extra),mysqli_real_escape_string($link,$var6extra));
		if($output==0)
		{
			$error="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character.</span>";
		}
		else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
		{
			$error="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
		}
		else
		{
			$check_file=mysqli_query($link,"select * from listing where tendor_id='".mysqli_real_escape_string($link,$tendid)."' and listing_file='".mysqli_real_escape_string($link,$fname)."'");
			if($fname=="")
			{
					$insert1=mysqli_query($link,"insert into listing values('".mysqli_real_escape_string($link,$tendid)."','".mysqli_real_escape_string($link,$listing_name)."','')");
					if($insert1==true)
					{
						$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
						$error="<img src='images/success.png' width='20px' height='20px'/>&nbsp;<span style='color:green'>Successfully List Uploaded</span>";
					}
					else
					{
						$error="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red'>Error..</span>";
					}
			}
			else
			{
				if($fsize<157286400)
				{
					if(mysqli_num_rows($check_file)>0 && file_exists("uploads/".$tendid."/".$fname))
					{
						$error="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red'>This File is already uploaded.</span>";
					}
					else
					{
						$insert1=mysqli_query($link,"insert into listing values('".mysqli_real_escape_string($link,$tendid)."','".mysqli_real_escape_string($link,$listing_name)."','".mysqli_real_escape_string($link,$fname)."')");
						$upload1=move_uploaded_file($tmpname,"uploads/".$tendid."/".$fname);
						if($insert1==true && $upload1==true)
						{
							$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
							$error="<img src='images/success.png' width='20px' height='20px'/>&nbsp;<span style='color:green'>Successfully List Uploaded</span>";
						}
						else
						{
							$error="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red'>Error..</span>";
						}
						
					}
				}
				else
				{
					$error="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red; font-weight:bold;'>Only PDF or Zip File of Max Size 80 MB Can be uploaded.</span>";	
				}
			
				
			}
			
		}
}



if(isset($update_listing_button))
{
	$oldlist=$oldlist1;
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$tendid=mysqli_real_escape_string($link,$_GET['tendid']);
	$oldfile=mysqli_real_escape_string($link,$_GET['oldfile']);
	$fname1=$_FILES['filename']['name'];
	$ftype1=$_FILES['filename']['type'];
    $fsize1=$_FILES['filename']['size'];
	
	
	$output=validate(mysqli_real_escape_string($link,$_POST['listingname']),mysqli_real_escape_string($link,$var2extra),mysqli_real_escape_string($link,$var3extra),mysqli_real_escape_string($link,$var4extra),mysqli_real_escape_string($link,$var5extra),mysqli_real_escape_string($link,$var6extra));
	if($output==0)
	{
		$error1="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$error1="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		if($fname1=="")
		{
			$sel2=mysqli_query($link,"update listing set listing_name='".mysqli_real_escape_string($link,$listingname)."' where listing_name='".mysqli_real_escape_string($link,$oldlist)."' and tendor_id='".mysqli_real_escape_string($link,$tendid)."'");
			if($sel2)
			{
				$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
				echo "<script>window.location='home.php?con=Listing&tendid=$tendid'</script>";
			}
			else
			{
				$error1="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red'>Error...</span>";
			}
		}
		else
		{
			if($fsize1<83886080)
			{
				unlink("uploads/$tendid/$oldfile");	
				mysqli_query($link,"update listing set listing_name='".mysqli_real_escape_string($link,$listingname)."', listing_file='".mysqli_real_escape_string($link,$fname1)."' where tendor_id='".mysqli_real_escape_string($link,$tendid)."' and listing_file='".mysqli_real_escape_string($link,$oldfile)."' and listing_name='".mysqli_real_escape_string($link,$oldlist)."'");
				move_uploaded_file($_FILES['filename']['tmp_name'],"uploads/$tendid/$fname1");
				$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
				echo "<script>window.location='home.php?con=Listing&tendid=$tendid'</script>";
			}
			else
			{					
				$error1="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='color:red'>Only PDF or Zip File of Max Size 80 MB Can be uploaded.</span>";
			}
		}
	}
	
	
	
	
}



if(isset($delete_list))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if($item=="")
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Please select any list to delete.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		foreach($item as $val)
		{
			$arr=explode(":",$val);
			mysqli_query($link,"delete from listing where listing_file='".mysqli_real_escape_string($link,$arr[0])."' and tendor_id='".mysqli_real_escape_string($link,$arr[1])."'");
			unlink("uploads/$arr[1]/$arr[0]");
		}
		$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
	}
}


if(isset($delete_tendor))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if($item=="")
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Please select any list to delete.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		foreach($item as $val)
		{
			mysqli_query($link,"delete from add_tendor where id='".mysqli_real_escape_string($link,$val)."'");
			mysqli_query($link,"delete from listing where tendor_id='".mysqli_real_escape_string($link,$val)."'");
			array_map('unlink', glob("uploads/$val/tendor/*.*"));
			rmdir("uploads/$val/tendor");
			array_map('unlink', glob("uploads/$val/*.*"));
			rmdir("uploads/$val");
		}
		$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
	}
}


if(isset($delete_form))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if($item=="")
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Please select any list to delete.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		foreach($item as $val)
		{
			$arr=explode(":",$val);
			mysqli_query($link,"delete from forms where form_name='".mysqli_real_escape_string($link,$arr[0])."' and id='".mysqli_real_escape_string($link,$arr[1])."'");
			mysqli_query($link,"delete from registration where form_id='".mysqli_real_escape_string($link,$arr[1])."'");
		}
		$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
	}
}


if(isset($delete_user))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if($item=="")
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Please select any list to delete.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		foreach($item as $val)
		{
			//$arr=explode(":",$val);
			mysqli_query($link,"delete from registration where id='".mysqli_real_escape_string($link,$val)."'");
			
		}
		$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
	}
}


if(isset($changepassword))
{
	$old=md5($oldpassword);
	$newp=md5($newpassword);
	
	if(!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,12}$/',$_POST['oldpassword']))
	{
		echo "<script>alert('Old Password must be at least 6 characters, no more than 12 characters, and must include at least one upper case letter, one lower case letter, and one numeric digit.')</script>";
	}
	else if(!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,12}$/',$_POST['newpassword']))
	{
		echo "<script>alert('New Password must be at least 6 characters, no more than 12 characters, and must include at least one upper case letter, one lower case letter, and one numeric digit.')</script>";
	}
	else
	{
		if($password!=$old)
		{
			echo "<script>alert('Old Password Is Wrong.')</script>";
		}
		else
		{
			$sel=mysqli_query($link,"update login set password='".mysqli_real_escape_string($link,$newp)."' where email='".mysqli_real_escape_string($link,$email)."' and password='".mysqli_real_escape_string($link,$password)."'");
			if($sel)
			{
			echo "<script>alert('Password Has Been Successfully Changed. Please Login To Continue.')</script>";
			session_destroy();
			echo "<script>window.location='admin.php'</script>";
			}
			else
			{
			echo "<script>alert('Database Error.')</script>";	
			}
		}
	}
	
	
}

if(isset($changeemail))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if(!preg_match('/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/',$_POST['oldemail']))
	{
		echo "<script>alert('Old Email Format is not Correct')</script>";
	}
	else if(!preg_match('/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/',$_POST['newemail']))
	{
		echo "<script>alert('New Email Format is not Correct')</script>";
	}
	else
	{
		if($oldemail!=$email)
		{
			echo "<script>alert('Old Email Is Wrong.')</script>";
		}
		else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
		{
			echo "<script>alert('CSRF Token Validation Failed')</script>";
		}
		else
		{
			$sel1=mysqli_query($link,"update login set email='".mysqli_real_escape_string($link,$newemail)."' where email='".mysqli_real_escape_string($link,$email)."'");
			if($sel1)
			{
			$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
			echo "<script>alert('Email Has Been Successfully Changed. Please Login To Continue.')</script>";
			session_destroy();
			echo "<script>window.location='admin.php'</script>";
			}
			else
			{
			echo "<script>alert('Database Error.')</script>";	
			}
		}
	}	
}


if(isset($create_form_button))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$output=validate(mysqli_real_escape_string($link,$_POST['form_name']),mysqli_real_escape_string($link,$_POST['event_name']),mysqli_real_escape_string($link,$var3extra),mysqli_real_escape_string($link,$_POST['start_date']),mysqli_real_escape_string($link,$var5extra),mysqli_real_escape_string($link,$var6extra));
	if($output==0)
	{
		$formmsg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character or Wrong Date Format.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$formmsg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		$event_name=mysqli_real_escape_string($link,$event_name);
		$effect=mysqli_query($link,"INSERT INTO `forms`(`form_name`, `event_name`, `event_time`, `timming`) VALUES ('".mysqli_real_escape_string($link,$form_name)."','".mysqli_real_escape_string($link,$event_name)."','".mysqli_real_escape_string($link,$start_date)."',now())"); 
		if($effect)
		{
			$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
			$formmsg="<img src='images/success.png' width='20px' height='20px'/>&nbsp;<span style='color:green'>Successfully Form Created</span>";
		}
		else
		{
			$formmsg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Error Please Try Again.</span>"; 
		}
	}
}
 

if(isset($delete_feedback))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if($item=="")
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Please select any list to delete.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		foreach($item as $val)
		{
			$arr=explode("~",$val);
			mysqli_query($link,"delete from feedback where id='".mysqli_real_escape_string($link,$arr[0])."'");
			unlink("feedback/".$arr[1]);
		}
		$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
	}
}



if(isset($delete_application))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if($item=="")
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Please select any list to delete.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		foreach($item as $val)
		{
			$arr=explode("~",$val);
			mysqli_query($link,"delete from application_form where id='".mysqli_real_escape_string($link,$arr[0])."'");
			unlink("application-form/passport-photo/".$arr[1]);
			unlink("application-form/DOB/".$arr[3]);
			unlink("application-form/10th-Certificate/".$arr[2]);
			unlink("application-form/aadhar/".$arr[4]);
		}
		$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
	}
}



if(isset($add_job_button))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$file_name=$job_id."_".$_FILES['job_file']['name'];
	$job_name=mysqli_real_escape_string($link,$job_name);
	$job_description=mysqli_real_escape_string($link,$job_description);
	$file_name=mysqli_real_escape_string($link,$file_name);
	
	$job_type=$_FILES['job_file']['type'];
	$job_size=$_FILES['job_file']['size'];
	
	$start=strtr($start_date,'/','-');
	$startdate=date("y-m-d",strtotime($start));
	
	$end=strtr($end_date,'/','-');
	$enddate=date("y-m-d",strtotime($end));
	
	
	$output=validate(mysqli_real_escape_string($link,$_POST['job_name']),mysqli_real_escape_string($link,$_POST['job_description']),mysqli_real_escape_string($link,$_POST['job_state']),mysqli_real_escape_string($link,rtrim($_POST['start_date'])),mysqli_real_escape_string($link,rtrim($_POST['end_date'])),mysqli_real_escape_string($link,rtrim($_POST['end_time'])));
	if($output==0)
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character or Wrong Date Format.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		if(($job_type=='application/pdf' || $job_type=='application/x-zip-compressed') && $job_size<83886080)
		{
			$select=mysqli_query($link,"insert into jobs values('','".mysqli_real_escape_string($link,$job_id)."','".mysqli_real_escape_string($link,$job_name)."','".mysqli_real_escape_string($link,$job_description)."','".mysqli_real_escape_string($link,$file_name)."','".mysqli_real_escape_string($link,$job_state)."','".mysqli_real_escape_string($link,$startdate)."','".mysqli_real_escape_string($link,$enddate)."','".mysqli_real_escape_string($link,$end_time)."')");
			if($select)
			{
				mkdir("jobs/$job_id/Job file",0777, true);
				$uploa=move_uploaded_file($_FILES['job_file']['tmp_name'],"jobs/$job_id/Job file/$file_name");
				if($uploa)
				{
					$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
					$insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Job Added.</span>";
				}
				else
				{
					$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";
				}
			}	
		}
		else
		{
			$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Only Pdf or ZIP File of Max Size 80 MB can be Uploaded.</span>";
		}
	}	
	
}



if(isset($edit_job_button))
{
	
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$job_name=mysqli_real_escape_string($link,$job_name);
	$job_description=mysqli_real_escape_string($link,$job_description);
	$file_name=mysqli_real_escape_string($link,$file_name);
	$job_file=$_FILES['job_file']['name'];
	$job_size1=$_FILES['job_file']['size'];
	$job_type1=$_FILES['job_file']['type'];
	$start=strtr($start_date,'/','-');
	$startdate=date("y-m-d",strtotime($start));
	
	$end=strtr($end_date,'/','-');
	$enddate=date("y-m-d",strtotime($end));
	
	$output=validate(mysqli_real_escape_string($link,$_POST['job_name']),mysqli_real_escape_string($link,$_POST['job_description']),mysqli_real_escape_string($link,$_POST['job_state']),mysqli_real_escape_string($link,rtrim($_POST['start_date'])),mysqli_real_escape_string($link,rtrim($_POST['end_date'])),mysqli_real_escape_string($link,rtrim($_POST['end_time'])));
	if($output==0)
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character or Wrong Date Format.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		if($job_file=="")
		{
			$select=mysqli_query($link,"update jobs set name='".mysqli_real_escape_string($link,$job_name)."', description='".mysqli_real_escape_string($link,$job_description)."', state='".mysqli_real_escape_string($link,$job_state)."', start='".mysqli_real_escape_string($link,$startdate)."', end='".mysqli_real_escape_string($link,$enddate)."', time='".mysqli_real_escape_string($link,$end_time)."' where jid='".mysqli_real_escape_string($link,$job_id)."'");	
			if($select)
			{
				$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
				$insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Job Updated.</span>";
			}
			else
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";
			}
		}
		else
		{
			if(($job_type1=='application/pdf' || $job_type1=='application/x-zip-compressed') && $job_size1<83886080)
			{
				$file_name=$job_id."_".$_FILES['job_file']['name'];
				$select=mysqli_query($link,"update jobs set name='".mysqli_real_escape_string($link,$job_name)."', file='".mysqli_real_escape_string($link,$file_name)."',description='".mysqli_real_escape_string($link,$job_description)."', state='".mysqli_real_escape_string($link,$job_state)."', start='".mysqli_real_escape_string($link,$startdate)."', end='".mysqli_real_escape_string($link,$enddate)."', time='".mysqli_real_escape_string($link,$end_time)."' where jid='".mysqli_real_escape_string($link,$job_id)."'");		
				unlink("jobs/".$job_id."/Job file/".$old_file);
				$upload=move_uploaded_file($_FILES['job_file']['tmp_name'],"jobs/$job_id/Job file/$file_name");
				if($select && $upload)
				{
					$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
					$insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Job Updated.</span>";
				}
				else
				{
					$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";
				}
			}
			else
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Only Pdf or Zip File of Max Size 80 MB can be Uploaded.</span>";
			}
		}	
	}		
}



if(isset($add_job_listing_button))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$fname=$_FILES['file_name']['name'];
	$ftype=$_FILES['file_name']['type'];
	$fsize=$_FILES['file_name']['size'];
	$listing_name=mysqli_real_escape_string($link,$listing_name);
	
	
	$output=validate(mysqli_real_escape_string($link,$_POST['listing_name']),mysqli_real_escape_string($link,$var2extra),mysqli_real_escape_string($link,$var3extra),mysqli_real_escape_string($link,$var4extra),mysqli_real_escape_string($link,$var5extra),mysqli_real_escape_string($link,$var6extra));
	if($output==0)
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		if($fname=="")
		{
			$sel=mysqli_query($link,"insert into job_listing values('','".mysqli_real_escape_string($link,$job_id)."','".mysqli_real_escape_string($link,$listing_name)."','')");
			if($sel)
			{
				$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
				$insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully List Added.</span>";		
			}
			else
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";	
			}		
		}
		else
		{
			if(($ftype=='application/pdf' || $ftype=='application/x-zip-compressed') && $fsize<83886080)
			{
				$file_name=$job_id."_".substr(md5(time()),0,5)."_".$_FILES['file_name']['name'];
				$upload=move_uploaded_file($_FILES['file_name']['tmp_name'],"jobs/$job_id/$file_name");
				$sel=mysqli_query($link,"insert into job_listing values('','".mysqli_real_escape_string($link,$job_id)."','".mysqli_real_escape_string($link,$listing_name)."','".mysqli_real_escape_string($link,$file_name)."')");
				if($sel && $upload)
				{
					$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
					$insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully List Added.</span>";		
				}
				else
				{
					$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";	
				}
			}
			else
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Only Pdf or ZIP File of Max Size 80 MB can be Uploaded.</span>";
			}
			
		}
	}
	
}



if(isset($update_job_listing_button))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$filename=$_FILES['filename']['name'];
	$filesize=$_FILES['filename']['size'];
	$filetype=$_FILES['filename']['type'];
	
	$output=validate(mysqli_real_escape_string($link,$_POST['listingname']),mysqli_real_escape_string($link,$var2extra),mysqli_real_escape_string($link,$var3extra),mysqli_real_escape_string($link,$var4extra),mysqli_real_escape_string($link,$var5extra),mysqli_real_escape_string($link,$var6extra));
	if($output==0)
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		if($filename=="")
		{
				$sel=mysqli_query($link,"update job_listing set name='".mysqli_real_escape_string($link,$listingname)."' where id='".mysqli_real_escape_string($link,$listing_id)."'");
				if($sel)
				{
					$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
					echo "<script>window.location='home.php?con=Job Listing&jobid=$jobid'</script>";		
				}
				else
				{
					$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";	
				}	
		}
		else
		{
				if(($filetype=='application/pdf' || $filetype=='application/x-zip-compressed') && $filesize<83886080)
				{
					unlink("jobs/".$jobid."/".$oldlist);
					$filename=$jobid."_".substr(md5(time()),0,5)."_".$_FILES['filename']['name'];
					$upload=move_uploaded_file($_FILES['filename']['tmp_name'],'jobs/'.$jobid.'/'.$filename);
					
					$sel=mysqli_query($link,"update job_listing set name='".mysqli_real_escape_string($link,$listingname)."', file='".mysqli_real_escape_string($link,$filename)."' where id='".mysqli_real_escape_string($link,$listing_id)."'");
					if($sel && $upload)
					{
						$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
						echo "<script>window.location='home.php?con=Job Listing&jobid=$jobid'</script>";
					}
					else
					{
						$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";	
					}
				}
				else
				{
					$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Only Pdf or ZIP File of Max Size 80 MB can be Uploaded.</span>";
				}
		}
	}	
	
}


if(isset($delete_job))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if($item=="")
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Please select any Job to delete.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		foreach($item as $val)
		{
			$arr=explode("~",$val);
			mysqli_query($link,"delete from jobs where jid='".mysqli_real_escape_string($link,$arr[0])."'");
			mysqli_query($link,"delete from job_listing where jid='".mysqli_real_escape_string($link,$arr[0])."'");
			array_map('unlink', glob("jobs/$arr[0]/Job file/*.*"));
			rmdir("jobs/$arr[0]/Job file");
			array_map('unlink', glob("jobs/$arr[0]/*.*"));
			rmdir("jobs/$arr[0]");
		}
		$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
	}
}

if(isset($delete_job_listing))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	if($item=="")
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>Please select any Job to delete.</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$err_msg="<img src='images/error.png' width='20px' height='20px'/>&nbsp;<span style='font-weight:bold; color:red;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		foreach($item as $val)
		{
			$arr=explode("~",$val);
			mysqli_query($link,"delete from job_listing where id='".mysqli_real_escape_string($link,$arr[0])."'");
			unlink("jobs/".$job_id."/".$arr[1]);
		}
		$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
	}
}

if(isset($add_circular_button))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$circular_file= substr(md5(time()),0,5)."_".$_FILES['circular_file']['name']; 
	$circular_type=$_FILES['circular_file']['type'];
	$circular_size=$_FILES['circular_file']['size'];
   
	$output=validate(mysqli_real_escape_string($link,$_POST['circular_no']),mysqli_real_escape_string($link,$_POST['description']),mysqli_real_escape_string($link,$var3extra),mysqli_real_escape_string($link,$_POST['start_date']),mysqli_real_escape_string($link,$var5extra),mysqli_real_escape_string($link,$var6extra));
	if($output==0)
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		if(($circular_type=='application/pdf' || $circular_type=='application/x-zip-compressed') && $circular_size<83886080)
		{
			  $upload=move_uploaded_file($_FILES['circular_file']['tmp_name'],'circular/'.$circular_file);
			   if($upload)
			   {
					$start_date=explode("-",$_POST['start_date']);
					$new_start_date=$start_date[2]."-".$start_date[1]."-".$start_date[0];
					
					$added_date=date('Y-m-d');
					$insert=mysqli_query($link,"INSERT INTO `circular`(`circular_no`,           `description`, `circular_file`, `publish_date`, `added_date`)       VALUES (
							'".mysqli_real_escape_string($link,$_POST['circular_no'])."',
							'".mysqli_real_escape_string($link,$_POST['description'])."',
							'".mysqli_real_escape_string($link,$circular_file)."',
							'".mysqli_real_escape_string($link,$new_start_date)."',
							'".mysqli_real_escape_string($link,$added_date)."'
							)"); 
							if($insert)
							{
								$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
							   $insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Circular Added.</span>"; 
							}
							else
							{
							   $insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>"; 
							}
							
			   }
		}
		else
		{
			$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Only Pdf or ZIP Files of Max Size 80 MB Can Be Uploaded.</span>";   
		}
		
	}

}


if(isset($edit_circular_button))
{
	$csrfToken = filter_input(INPUT_POST, 'csrf_token', FILTER_SANITIZE_STRING);
	$output=validate(mysqli_real_escape_string($link,$_POST['circular_no']),mysqli_real_escape_string($link,$_POST['description']),mysqli_real_escape_string($link,$var3extra),mysqli_real_escape_string($link,$_POST['start_date']),mysqli_real_escape_string($link,$var5extra),mysqli_real_escape_string($link,$var6extra));
	if($output==0)
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>You Can not Enter Special Character</span>";
	}
	else if(!$csrfToken || $csrfToken !== $_SESSION['csrf_token'])
	{
		$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>CSRF Token Validation Failed</span>";
	}
	else
	{
		 if($_FILES['circular_file']['name']=="")
		{
			$start_date=explode("-",$_POST['start_date']);
			$start_date=$start_date[2]."-".$start_date[1]."-".$start_date[0];
			
			$update= mysqli_query($link,"UPDATE `circular` SET `circular_no`='".mysqli_real_escape_string($link,$_POST['circular_no'])."',`description`='".mysqli_real_escape_string($link, $_POST['description'])."',`publish_date`='".mysqli_real_escape_string($link,$start_date)."' WHERE id='".mysqli_real_escape_string($link,$_GET['id'])."'");
			if($update)
			{
				$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
				$insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Circular Updated.</span>"; 
			}
			else
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";
			}
		}
		else
		{		
			if(($_FILES['circular_file']['type']=='application/pdf' || $_FILES['circular_file']['type']=='application/x-zip-compressed') && $_FILES['circular_file']['size']<83886080)
			{
				$start_date=explode("-",$_POST['start_date']);
				$start_date=$start_date[2]."-".$start_date[1]."-".$start_date[0];
				$new_circular_name= substr(md5(time()),0,5)."_".$_FILES['circular_file']['name'];
					unlink("circular/".$_POST['old_circular']);
					$upload=move_uploaded_file($_FILES['circular_file']['tmp_name'],'circular/'.$new_circular_name);
			  
				if($upload)
				{
					$update= mysqli_query($link,"UPDATE `circular` SET `circular_no`='".mysqli_real_escape_string($link,$_POST['circular_no'])."',`description`='".mysqli_real_escape_string($link, $_POST['description'])."',`publish_date`='".mysqli_real_escape_string($link,$start_date)."', `circular_file`='".mysqli_real_escape_string($link,$new_circular_name)."' WHERE id='".mysqli_real_escape_string($link,$_GET['id'])."'");
					if($update)
					{
						$_SESSION['csrf_token'] = bin2hex(random_bytes(35));
						$insert_msg="<img src='images/success.png' width='20px' height='20px'>&nbsp;<span style='color:green; font-weight:bold;'>Successfully Circular Updated.</span>"; 
					}
					else
					{
						$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";
					}
				}
				else
				{
					 $insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Error.</span>";
				}
			}
			else
			{
				$insert_msg="<img src='images/error.png' width='20px' height='20px'>&nbsp;<span style='color:red; font-weight:bold;'>Only Pdf or Zip Files of Max Size 80 MB Can Be Uploaded.</span>";
			}
		}
	} 
}
?>
   

    
            
            <!-- /.navbar-top-links -->

            <div class="navbar-default sidebar" role="navigation">
                <?php include('includes/sidebar.php'); ?>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->
        </nav>

        <!-- Page Content -->
        <div id="page-wrapper">
        
        	<div class="row">
                <div class="col-lg-12">
                    <h3 class="page-header" style="font-weight:bold;">
                    <?php
						if(mysqli_real_escape_string($link,$_GET['con']))
						{
							$con=mysqli_real_escape_string($link,$_GET['con']);
							echo $con;
						}
						else
						{
							$con="Add Tenders";
							echo $con;
						}
						?>
                    </h3>
                </div>
                
             </div>
                        
                        <?php
						switch($con)
						{
							case "Add Tenders":
							{
								include("includes/add_tendor.php");
								break;
							}
							case "View Tenders":
							{
								include("includes/view_tendor.php");
								break;
							}
							case "View Registration":
							{
								include("includes/view_registration.php");
								break;
							}
							case "Edit Tenders":
							{
								include("includes/edit_tendor.php");
								break;
							}
							case "Add Listing":
							{
								include("includes/add_listing.php");
								break;
							}
							case "Listing":
							{
								include("includes/listing.php");
								break;
							}
							case "Edit Listing":
							{
								include("includes/edit_listing.php");
								break;
							}
							case "Create Form":
							{
								include("includes/create_form.php");
								break;
							}
							case "View Form":
							{
								include("includes/view_form.php");
								break;
							}
                            case "Open Feedback":
							{
								include("includes/view_feedback.php");
								break;
							}
                            case "Close Feedback":
							{
								include("includes/close_feedback.php");
								break;
							}
							
							case "Add Job":
							{
								include("includes/add_job.php");
								break;
							}
							case "View Job":
							{
								include("includes/view_job.php");
								break;
							}
							case "Edit Job":
							{
								include("includes/edit_job.php");
								break;
							}
							case "Job Listing":
							{
								include("includes/job_listing.php");
								break;
							}
							case "Add Job Listing":
							{
								include("includes/add_job_listing.php");
								break;
							}
							case "Edit Job Listing":
							{
								include("includes/edit_job_listing.php");
								break;	
							}
                            case "View Application":
							{
								include("includes/view_application.php");
								break;
							}
							case "View Profile":
							{
								include("includes/view_profile.php");
								break;
							}
							case "Add Circular":
							{
								include("includes/add_circular.php");
								break;
							}
							case "View Circular":
							{
								include("includes/view_circular.php");
								break;
							}
							case "Edit Circular":
							{
								include("includes/edit_circular.php");
								break;
							}
						}
						?>
                  
            
        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="bower_components/jquery/dist/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="bower_components/metisMenu/dist/metisMenu.min.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="dist/js/sb-admin-2.js"></script>
    
    <script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
    <script src="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript" src="bower_components/editor/nicEdit.js"></script>
    <script src="js/jquery-ui.js"></script>
	<script>
          $(function() {
            $( "#start_date" ).datepicker({dateFormat:'dd-mm-yy'});
            $( "#end_date" ).datepicker({dateFormat:'dd-mm-yy'});
			 $( "#update_start_date" ).datepicker({dateFormat:'dd-mm-yy'});
            $( "#update_end_date" ).datepicker({dateFormat:'dd-mm-yy'});
			$( "#search_start_date" ).datepicker({dateFormat:'dd-mm-yy'});
            $( "#search_end_date" ).datepicker({dateFormat:'dd-mm-yy'});
	
          });


$(document).ready( function () {
  var table = $('#dataTables-example').DataTable();
  $('div.dataTables_filter input').attr('placeholder', 'Keyword');
} );


function deleteCircular(id,old_circular,csrf_token)
{
   var check=confirm("Do You Really Want To Delete This Circular.");
	if(check)
	{
		$.post("includes/delete_circular.php",{"id":id,"old_circular":old_circular, "csrf_token":csrf_token},function(data)
		{
			if(data=="Success")
			{
				window.location.reload();
			}
			else if(data=="Failure")
			{
				alert("Error.Please Try Again.");
			}
		}
		)
	} 
}
		  
    </script>
    <script>
	function changeEmail()
	{
		$("#changeEmail").modal("show");
	}
	function changePassword()
	{
		$("#changePassword").modal("show");
	}
	function addListing()
	{
		$("#addListing").modal("show");
	}
	
		
	</script>

            <script>
            function reply(id,csrf_token)
            {
            $.post("includes/reply.php",{"id":id, "csrf_token":csrf_token},function(data)
            {
            if(data=="success")
            {
            window.location="home.php?con=Open Feedback";
            }
            else
            {
            alert("Failure")
            }
            }
            )
            }
            </script>
			
<script type="text/javascript">
     bkLib.onDomLoaded(function() { nicEditors.allTextAreas() });
</script>
   
    <script src="js/add_tendor_validation.js" type="text/javascript"></script>
    <script src="js/edit_tendor_validation.js" type="text/javascript"></script>
    <script src="js/add_listing_validation.js" type="text/javascript"></script>
    <script src="js/change_validation.js" type="text/javascript"></script>
    <script src="js/change_file_validation.js" type="text/javascript"></script>
    <script src="js/add_job_validation.js" type="text/javascript"></script>
    <script src="js/edit_job_validation.js" type="text/javascript"></script>
    <script src="js/add_job_listing_validation.js" type="text/javascript"></script>
    
  
  <!--Change Email Dialog -->
  <div id="changeEmail" class="modal fade" role="dialog">
  	<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
    <form method="post" onSubmit="return changeEmailValidate()">
		<input type="hidden" name="csrf_token" id="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? '' ?>">
      <div class="modal-header" style="background-color:#003; color:#FFF;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Change Email</h4>
      </div>
      <div class="modal-body">
        <input type="text" class="form-control" name="oldemail" id="oldemail" placeholder="Old Email" />
        <span id="oldemailresult" class="valid"></span>
        <br/>
         <input type="text" class="form-control" name="newemail" id="newemail" placeholder="New Email" />
         <span id="newemailresult" class="valid"></span>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger" name="changeemail" id="changeemail">Change</button>
      </div>
      </form>
    </div>

  </div>
</div>
  

<!-- Change Password Dialog-->

    <div id="changePassword" class="modal fade" role="dialog">
  	<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
    <form method="post" onSubmit="return changePasswordValidate()">
      <div class="modal-header" style="background-color:#003; color:#FFF;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Change Password</h4>
      </div>
      <div class="modal-body">
        <input type="password" class="form-control" name="oldpassword" id="oldpassword" placeholder="Old Password" />
        <span id="oldpasswordresult" class="valid"></span>
        <br/>
         <input type="password" class="form-control" name="newpassword" id="newpassword" placeholder="New Password" />
         <span id="newpasswordresult" class="valid"></span>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger" name="changepassword" id="changepassword">Change</button>
      </div>
      </form>
    </div>

  </div>
</div>  
</body>

</html>