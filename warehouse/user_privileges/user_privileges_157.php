<?php


//This is the access privilege file
$is_admin=false;

$current_user_roles='H18';

$current_user_parent_role_seq='H1::H2::H3::H18';

$current_user_profiles=array(22,);

$profileGlobalPermission=array('1'=>1,'2'=>1,);

$profileTabsPermission=array('1'=>0,'2'=>1,'4'=>0,'6'=>0,'7'=>1,'8'=>0,'9'=>0,'10'=>0,'13'=>0,'14'=>0,'15'=>0,'16'=>0,'18'=>1,'19'=>1,'20'=>1,'21'=>1,'22'=>0,'23'=>0,'25'=>0,'26'=>1,'33'=>1,'36'=>1,'37'=>0,'38'=>1,'39'=>1,'40'=>1,'42'=>0,'43'=>1,'44'=>1,'45'=>1,'47'=>0,'48'=>1,'50'=>0,'51'=>0,'52'=>0,'53'=>0,'28'=>0,'3'=>0,);

$profileActionPermission=array(2=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),4=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,10=>0,14=>0,),6=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,10=>0,14=>0,),7=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,8=>0,9=>0,10=>0,14=>1,),8=>array(0=>0,1=>0,2=>1,4=>0,7=>0,6=>0,),9=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),10=>array(0=>0,1=>0,2=>1,4=>0,7=>0,),13=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,8=>0,10=>0,14=>1,),14=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,10=>0,14=>1,),15=>array(0=>1,1=>1,2=>1,4=>0,7=>1,14=>1,),16=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),18=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),19=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,),20=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,14=>1,),21=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,14=>1,),22=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,14=>1,),23=>array(0=>1,1=>1,2=>1,4=>0,7=>1,5=>1,6=>1,14=>1,),25=>array(0=>1,1=>0,2=>0,4=>0,7=>0,6=>0,13=>0,),33=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),37=>array(0=>0,1=>0,2=>1,4=>0,7=>0,5=>0,6=>0,10=>0,14=>1,),42=>array(0=>1,1=>1,2=>1,4=>0,7=>1,5=>0,6=>0,10=>0,14=>1,),43=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),44=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),45=>array(0=>1,1=>1,2=>1,4=>1,7=>1,5=>0,6=>0,10=>0,14=>1,),47=>array(0=>0,1=>0,2=>1,4=>0,7=>0,),50=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,14=>0,),51=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,14=>0,),52=>array(0=>0,1=>0,2=>1,3=>0,4=>0,7=>0,14=>1,),53=>array(0=>0,1=>0,2=>0,3=>0,4=>0,7=>0,),26=>array(14=>1,),);

$current_user_groups=array(3,);

$subordinate_roles=array('H19','H37','H46','H47',);

$parent_roles=array('H1','H2','H3',);

$subordinate_roles_users=array('H19'=>array(33,76,77,78,),'H37'=>array(86,87,148,158,175,183,),'H46'=>array(100,101,102,103,104,105,106,107,108,109,110,111,112,113,114,116,117,118,119,120,121,122,123,124,125,126,127,128,129,130,131,132,133,134,135,136,137,138,139,207,211,213,216,217,221,222,223,225,229,231,235,237,242,244,245,256,257,),'H47'=>array(188,189,190,191,192,193,194,195,196,197,198,199,200,201,202,203,204,205,206,208,209,210,212,214,215,218,219,220,224,226,227,228,230,232,233,234,236,238,239,240,241,243,253,254,255,),);

$user_info=array('user_name'=>'ragarces','is_admin'=>'off','user_password'=>'$2y$10$q1qucSgQG00fV/1X1z3xae9LQZBaLyWwzpt1xKxZFC.qaT5H.S1cS','confirm_password'=>'$2y$10$q1qucSgQG00fV/1X1z3xae9LQZBaLyWwzpt1xKxZFC.qaT5H.S1cS','first_name'=>'Ronald','last_name'=>'Garces','roleid'=>'H18','email1'=>'ragarces@sfgroupcompanies.com','status'=>'Inactive','activity_view'=>'Today','lead_view'=>'Today','hour_format'=>'12','end_hour'=>'','start_hour'=>'09:00','is_owner'=>'','title'=>'','phone_work'=>'','department'=>'','phone_mobile'=>'','reports_to_id'=>'','phone_other'=>'','email2'=>'','phone_fax'=>'','secondaryemail'=>'','phone_home'=>'','date_format'=>'dd-mm-yyyy','signature'=>'','description'=>'','address_street'=>'','address_city'=>'','address_state'=>'','address_postalcode'=>'','address_country'=>'','accesskey'=>'XBok7irt4fLy0LC5','time_zone'=>'Asia/Brunei','currency_id'=>'1','currency_grouping_pattern'=>'123,456,789','currency_decimal_separator'=>'.','currency_grouping_separator'=>',','currency_symbol_placement'=>'$1.0','imagename'=>'','internal_mailer'=>'0','theme'=>'softed','language'=>'en_us','reminder_interval'=>'','phone_crm_extension'=>'','no_of_currency_decimals'=>'2','truncate_trailing_zeros'=>'0','dayoftheweek'=>'Sunday','callduration'=>'5','othereventduration'=>'5','calendarsharedtype'=>'public','default_record_view'=>'Summary','leftpanelhide'=>'0','rowheight'=>'medium','defaulteventstatus'=>'','defaultactivitytype'=>'','hidecompletedevents'=>'0','defaultcalendarview'=>'','defaultlandingpage'=>'Home','userlabel'=>'Ronald Garces','rpas_no'=>'','rpas_no_exp_date'=>'','assigned_ground_crew'=>'0','currency_name'=>'Philippines, Pesos','currency_code'=>'PHP','currency_symbol'=>'Php','conv_rate'=>'1.00000','record_id'=>'','id'=>'157');
?>