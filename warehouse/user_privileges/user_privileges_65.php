<?php


//This is the access privilege file
$is_admin=false;

$current_user_roles='H25';

$current_user_parent_role_seq='H1::H2::H3::H52::H6::H25';

$current_user_profiles=array(29,);

$profileGlobalPermission=array('1'=>1,'2'=>1,);

$profileTabsPermission=array('1'=>0,'2'=>1,'4'=>1,'6'=>1,'7'=>1,'8'=>0,'9'=>0,'10'=>0,'13'=>0,'14'=>0,'15'=>1,'16'=>0,'18'=>1,'19'=>1,'20'=>0,'21'=>0,'22'=>0,'23'=>0,'25'=>1,'26'=>1,'33'=>1,'36'=>1,'37'=>1,'38'=>1,'39'=>1,'40'=>1,'42'=>1,'43'=>1,'44'=>1,'45'=>1,'47'=>1,'48'=>1,'50'=>1,'51'=>1,'52'=>0,'53'=>0,'54'=>0,'55'=>0,'56'=>0,'57'=>0,'28'=>0,'3'=>0,);

$profileActionPermission=array(2=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),4=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,8=>0,10=>0,14=>1,),6=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,8=>0,10=>0,14=>1,),7=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,8=>0,9=>0,10=>0,14=>1,),8=>array(0=>0,1=>0,2=>1,4=>0,7=>0,6=>0,),9=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),10=>array(0=>0,1=>0,2=>1,4=>0,7=>0,),13=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,10=>0,14=>1,),14=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,10=>0,14=>1,),15=>array(0=>0,1=>0,2=>1,4=>0,7=>0,14=>1,),16=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),18=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),19=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,),20=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),21=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),22=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),23=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),25=>array(0=>1,1=>0,2=>0,4=>0,7=>0,6=>1,13=>1,),26=>array(0=>0,1=>0,2=>1,4=>0,7=>0,14=>1,),33=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),37=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),42=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),43=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),44=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),45=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),47=>array(0=>0,1=>0,2=>1,4=>0,7=>0,),50=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),51=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),52=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),53=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,),54=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,),55=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,),56=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,),57=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,14=>1,15=>1,16=>1,),);

$current_user_groups=array(66,3,);

$subordinate_roles=array();

$parent_roles=array('H1','H2','H3','H52','H6',);

$subordinate_roles_users=array();

$user_info=array('user_name'=>'emsmith','is_admin'=>'off','user_password'=>'$2y$10$.iuoi.rfV2jfvDopVDJnB.6NtW3x6BTJPKn13Zq.d320157zcwh3u','confirm_password'=>'$2y$10$.iuoi.rfV2jfvDopVDJnB.6NtW3x6BTJPKn13Zq.d320157zcwh3u','first_name'=>'Edlyn','last_name'=>'Smith','roleid'=>'H25','email1'=>'emsmith@agridomcorp.com','status'=>'Inactive','activity_view'=>'Today','lead_view'=>'Today','hour_format'=>'12','end_hour'=>'','start_hour'=>'09:00','is_owner'=>'','title'=>'Encoder','phone_work'=>'','department'=>'Luzon Branch','phone_mobile'=>'','reports_to_id'=>'','phone_other'=>'','email2'=>'','phone_fax'=>'','secondaryemail'=>'','phone_home'=>'','date_format'=>'dd-mm-yyyy','signature'=>'','description'=>'','address_street'=>'','address_city'=>'','address_state'=>'','address_postalcode'=>'','address_country'=>'','accesskey'=>'zvU2oKcgV8kNufM','time_zone'=>'Asia/Brunei','currency_id'=>'1','currency_grouping_pattern'=>'123,456,789','currency_decimal_separator'=>'.','currency_grouping_separator'=>',','currency_symbol_placement'=>'$1.0','imagename'=>'','internal_mailer'=>'0','theme'=>'softed','language'=>'en_us','reminder_interval'=>'','phone_crm_extension'=>'','no_of_currency_decimals'=>'2','truncate_trailing_zeros'=>'0','dayoftheweek'=>'Sunday','callduration'=>'5','othereventduration'=>'5','calendarsharedtype'=>'public','default_record_view'=>'Summary','leftpanelhide'=>'0','rowheight'=>'medium','defaulteventstatus'=>'','defaultactivitytype'=>'','hidecompletedevents'=>'0','defaultcalendarview'=>'','defaultlandingpage'=>'Home','userlabel'=>'Edlyn Smith','rpas_no'=>'','rpas_no_exp_date'=>'','assigned_ground_crew'=>'0','drivers_license_no'=>'','drivers_license_no_exp_date'=>'','not_system_user'=>'0','currency_name'=>'Philippines, Pesos','currency_code'=>'PHP','currency_symbol'=>'Php','conv_rate'=>'1.00000','record_id'=>'','id'=>'65');
?>