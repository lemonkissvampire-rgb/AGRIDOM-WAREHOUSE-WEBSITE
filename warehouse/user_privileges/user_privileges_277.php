<?php


//This is the access privilege file
$is_admin=false;

$current_user_roles='H6';

$current_user_parent_role_seq='H1::H2::H3::H52::H6';

$current_user_profiles=array(5,);

$profileGlobalPermission=array('1'=>1,'2'=>1,);

$profileTabsPermission=array('1'=>0,'2'=>1,'4'=>1,'6'=>0,'7'=>1,'8'=>0,'9'=>0,'10'=>0,'13'=>0,'14'=>0,'15'=>0,'16'=>0,'18'=>1,'19'=>0,'20'=>0,'21'=>1,'22'=>0,'23'=>0,'24'=>0,'25'=>0,'26'=>1,'27'=>0,'31'=>0,'33'=>0,'36'=>1,'37'=>1,'38'=>1,'39'=>1,'40'=>1,'42'=>0,'43'=>1,'44'=>1,'45'=>1,'46'=>0,'47'=>0,'48'=>1,'50'=>1,'51'=>1,'52'=>1,'53'=>0,'54'=>1,'55'=>0,'56'=>0,'57'=>0,'58'=>0,'59'=>1,'60'=>1,'28'=>0,'3'=>0,);

$profileActionPermission=array(2=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),4=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>1,6=>1,8=>0,10=>0,14=>1,),6=>array(0=>1,1=>1,2=>1,4=>0,7=>1,5=>0,6=>0,8=>0,10=>0,14=>0,),8=>array(0=>0,1=>0,2=>1,4=>0,7=>0,6=>0,),9=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),10=>array(0=>0,1=>0,2=>1,4=>0,7=>0,),13=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,10=>0,14=>1,),14=>array(0=>1,1=>1,2=>1,4=>0,7=>1,5=>1,6=>1,10=>0,14=>1,),15=>array(0=>1,1=>1,2=>1,4=>0,7=>1,14=>1,),16=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),18=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),19=>array(0=>1,1=>1,2=>1,4=>0,7=>1,5=>0,6=>0,),20=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),21=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,14=>0,),22=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>0,),23=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>0,),25=>array(0=>1,1=>0,2=>0,4=>0,7=>0,6=>0,13=>0,),31=>array(0=>0,1=>0,2=>0,4=>0,7=>0,5=>1,6=>1,8=>1,11=>1,12=>1,),33=>array(0=>0,1=>0,2=>1,4=>0,7=>0,14=>1,),37=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),42=>array(0=>1,1=>1,2=>1,4=>0,7=>1,5=>0,6=>0,10=>0,14=>0,),47=>array(0=>0,1=>0,2=>1,4=>0,7=>0,),50=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),51=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),52=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),53=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,14=>0,),54=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,),55=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,),56=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,),57=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,14=>0,15=>1,16=>1,17=>1,),58=>array(0=>1,1=>1,2=>1,3=>0,4=>0,7=>1,5=>0,6=>0,8=>0,10=>0,14=>0,15=>0,16=>0,17=>0,),7=>array(14=>1,),26=>array(14=>1,),43=>array(14=>1,),44=>array(14=>1,),45=>array(14=>1,),);

$current_user_groups=array(3,);

$subordinate_roles=array('H14','H25','H32','H48',);

$parent_roles=array('H1','H2','H3','H52',);

$subordinate_roles_users=array('H14'=>array(22,23,24,44,45,46,90,311,387,),'H25'=>array(55,58,65,),'H32'=>array(6,67,68,265,),'H48'=>array(287,365,),);

$user_info=array('user_name'=>'nmgenosas','is_admin'=>'off','user_password'=>'$2y$10$e9d4X9DcPPcS90XrMG/f7OhNllH1lEGvzz5gvu6AZKki2hvTc7BlS','confirm_password'=>'$2y$10$e9d4X9DcPPcS90XrMG/f7OhNllH1lEGvzz5gvu6AZKki2hvTc7BlS','first_name'=>'Nickholai Jimm','last_name'=>'Genosas','roleid'=>'H6','email1'=>'nmgenosas@sfgroupcompanies.com','status'=>'Active','activity_view'=>'Today','lead_view'=>'Today','hour_format'=>'12','end_hour'=>'','start_hour'=>'09:00','is_owner'=>'','title'=>'','phone_work'=>'','department'=>'','phone_mobile'=>'','reports_to_id'=>'','phone_other'=>'','email2'=>'','phone_fax'=>'','secondaryemail'=>'','phone_home'=>'','date_format'=>'mm-dd-yyyy','signature'=>'','description'=>'','address_street'=>'','address_city'=>'','address_state'=>'','address_postalcode'=>'','address_country'=>'','accesskey'=>'6di06USK3tXb1nj','time_zone'=>'UTC','currency_id'=>'1','currency_grouping_pattern'=>'123,456,789','currency_decimal_separator'=>'.','currency_grouping_separator'=>',','currency_symbol_placement'=>'$1.0','imagename'=>'0','internal_mailer'=>'0','theme'=>'softed','language'=>'en_us','reminder_interval'=>'','phone_crm_extension'=>'','no_of_currency_decimals'=>'2','truncate_trailing_zeros'=>'0','dayoftheweek'=>'Sunday','callduration'=>'5','othereventduration'=>'5','calendarsharedtype'=>'public','default_record_view'=>'Summary','leftpanelhide'=>'0','rowheight'=>'medium','defaulteventstatus'=>'','defaultactivitytype'=>'','hidecompletedevents'=>'0','defaultcalendarview'=>'','defaultlandingpage'=>'Home','userlabel'=>'Nickholai Jimm Genosas','rpas_no'=>'','rpas_no_exp_date'=>'','assigned_ground_crew'=>'','drivers_license_no'=>'','drivers_license_no_exp_date'=>'','not_system_user'=>'0','esign_photo'=>'','currency_name'=>'Philippines, Pesos','currency_code'=>'PHP','currency_symbol'=>'Php','conv_rate'=>'1.00000','record_id'=>'','id'=>'277');
?>