<?php


//This is the access privilege file
$is_admin=false;

$current_user_roles='H43';

$current_user_parent_role_seq='H1::H2::H3::H43';

$current_user_profiles=array(49,);

$profileGlobalPermission=array('1'=>1,'2'=>1,);

$profileTabsPermission=array('1'=>0,'2'=>0,'4'=>0,'6'=>0,'7'=>0,'8'=>0,'9'=>0,'10'=>0,'13'=>0,'14'=>0,'15'=>1,'16'=>0,'18'=>1,'19'=>1,'20'=>0,'21'=>1,'22'=>0,'23'=>0,'25'=>0,'26'=>0,'33'=>1,'36'=>1,'37'=>0,'38'=>1,'39'=>1,'40'=>1,'42'=>1,'43'=>1,'44'=>1,'45'=>1,'47'=>0,'48'=>1,'50'=>1,'51'=>1,'52'=>1,'53'=>1,'54'=>0,'55'=>1,'56'=>1,'57'=>0,'28'=>0,'3'=>0,);

$profileActionPermission=array(2=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,10=>0,14=>0,),4=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,10=>0,14=>0,),6=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,10=>0,14=>0,),7=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,9=>0,10=>0,14=>0,),8=>array(0=>0,1=>0,2=>1,4=>0,7=>0,6=>0,),9=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>0,),10=>array(0=>0,1=>0,2=>1,4=>0,7=>0,),13=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,10=>0,14=>0,),14=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,10=>0,14=>0,),15=>array(0=>1,1=>1,2=>1,4=>0,7=>1,14=>1,),16=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>0,),18=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),19=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,),20=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>0,),21=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,14=>0,),22=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>0,),23=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>0,),25=>array(0=>1,1=>0,2=>0,4=>0,7=>0,6=>0,13=>0,),26=>array(0=>0,1=>0,2=>1,4=>0,7=>0,14=>0,),33=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),37=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,10=>0,14=>0,),42=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),43=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),44=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),45=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),47=>array(0=>0,1=>0,2=>1,4=>0,7=>0,),50=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),51=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),52=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),53=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),54=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,),55=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,),56=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,),57=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,14=>0,15=>0,16=>0,17=>0,),);

$current_user_groups=array(3,);

$subordinate_roles=array('H44','H45','H50',);

$parent_roles=array('H1','H2','H3',);

$subordinate_roles_users=array('H44'=>array(95,320,),'H45'=>array(96,152,153,163,249,250,),'H50'=>array(142,185,280,),);

$user_info=array('user_name'=>'edcolobong','is_admin'=>'off','user_password'=>'$2y$10$LBrGDC0GqXovEAQC1pkxf.fgNOfLwiFnI43l1K6lbcjMi0UFYKMZu','confirm_password'=>'$2y$10$9K4wX0hLcsoA2uR08Ed6uucz9ht4Dnw2hV7HK.ULCK1cU1oR.NJPW','first_name'=>'Elpidio','last_name'=>'Colobong Jr.','roleid'=>'H43','email1'=>'edcolobong@sfgroupcompanies.com','status'=>'Active','activity_view'=>'Today','lead_view'=>'Today','hour_format'=>'12','end_hour'=>'','start_hour'=>'09:00','is_owner'=>'','title'=>'','phone_work'=>'','department'=>'','phone_mobile'=>'','reports_to_id'=>'','phone_other'=>'','email2'=>'','phone_fax'=>'','secondaryemail'=>'','phone_home'=>'','date_format'=>'mm-dd-yyyy','signature'=>'','description'=>'','address_street'=>'','address_city'=>'','address_state'=>'','address_postalcode'=>'','address_country'=>'','accesskey'=>'WkUcWV5x7r0gO9tf','time_zone'=>'Asia/Taipei','currency_id'=>'1','currency_grouping_pattern'=>'123,456,789','currency_decimal_separator'=>'.','currency_grouping_separator'=>',','currency_symbol_placement'=>'$1.0','imagename'=>'','internal_mailer'=>'0','theme'=>'softed','language'=>'en_us','reminder_interval'=>'','phone_crm_extension'=>'','no_of_currency_decimals'=>'2','truncate_trailing_zeros'=>'0','dayoftheweek'=>'Sunday','callduration'=>'5','othereventduration'=>'5','calendarsharedtype'=>'public','default_record_view'=>'Summary','leftpanelhide'=>'0','rowheight'=>'medium','defaulteventstatus'=>'','defaultactivitytype'=>'','hidecompletedevents'=>'0','defaultcalendarview'=>'','defaultlandingpage'=>'Home','userlabel'=>'Elpidio Colobong Jr.','rpas_no'=>'','rpas_no_exp_date'=>'','assigned_ground_crew'=>'','drivers_license_no'=>'','drivers_license_no_exp_date'=>'','not_system_user'=>'0','currency_name'=>'Philippines, Pesos','currency_code'=>'PHP','currency_symbol'=>'Php','conv_rate'=>'1.00000','record_id'=>'','id'=>'288');
?>