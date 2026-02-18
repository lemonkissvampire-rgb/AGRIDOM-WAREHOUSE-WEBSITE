<?php


//This is the sharing access privilege file
$defaultOrgSharingPermission=array('2'=>2,'4'=>2,'6'=>2,'7'=>2,'9'=>3,'13'=>3,'16'=>3,'20'=>2,'21'=>2,'22'=>2,'23'=>2,'26'=>2,'8'=>2,'14'=>2,'31'=>3,'33'=>2,'37'=>2,'39'=>2,'42'=>2,'43'=>3,'44'=>3,'45'=>3,'47'=>2,'18'=>2,'10'=>2,'50'=>2,'51'=>2,'52'=>2,'53'=>2,'54'=>2,'55'=>2,'56'=>2,'57'=>2,'58'=>2,'61'=>2,);

$related_module_share=array(2=>array(6,),13=>array(6,),20=>array(6,2,),22=>array(6,2,20,),23=>array(6,22,),);

$Leads_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Leads_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Leads_Emails_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Leads_Emails_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Contacts_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Contacts_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_Potentials_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_Potentials_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_HelpDesk_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_HelpDesk_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_Emails_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_Emails_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_Quotes_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_Quotes_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_SalesOrder_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_SalesOrder_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_Invoice_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Accounts_Invoice_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Potentials_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Potentials_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Potentials_Quotes_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Potentials_Quotes_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Potentials_SalesOrder_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Potentials_SalesOrder_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$HelpDesk_share_read_permission=array('ROLE'=>array('H27'=>array(60,61,74,75,141,147,181,259,362,364,404,),'H52'=>array(146,182,302,321,382,402,),'H55'=>array(165,173,180,361,401,),'H39'=>array(184,),'H48'=>array(287,365,),'H2'=>array(32,186,),'H3'=>array(18,),'H12'=>array(37,41,52,91,),'H13'=>array(21,),'H67'=>array(80,),'H18'=>array(89,157,),'H19'=>array(10,33,76,77,78,129,131,175,207,308,),'H37'=>array(86,87,148,158,),'H46'=>array(100,101,102,103,105,106,108,109,110,111,112,113,114,116,117,118,119,120,121,122,123,124,125,126,127,128,130,132,133,134,135,136,137,138,139,211,213,216,217,221,222,223,225,229,231,232,235,237,242,244,245,256,271,282,284,306,313,316,323,324,325,326,327,332,334,366,367,373,374,375,386,388,391,392,393,408,410,),'H47'=>array(188,189,190,191,192,193,194,195,196,197,198,199,200,201,202,203,204,205,206,208,209,210,212,214,215,218,219,220,224,226,227,228,230,233,234,236,238,239,240,241,243,253,254,255,272,273,274,279,281,283,285,286,295,296,297,298,299,309,312,314,315,318,331,333,338,339,340,341,342,343,344,345,346,347,348,349,359,368,369,370,371,372,380,383,384,385,389,394,395,396,397,398,405,407,409,414,415,452,),'H62'=>array(104,),'H20'=>array(35,268,310,),'H21'=>array(17,57,),'H40'=>array(92,269,317,),'H53'=>array(160,),'H26'=>array(),'H30'=>array(),'H31'=>array(170,171,),'H42'=>array(12,16,),'H34'=>array(),'H35'=>array(71,107,303,),'H36'=>array(72,81,115,149,159,172,261,263,270,291,379,),'H4'=>array(15,150,304,307,),'H43'=>array(143,144,266,288,289,),'H44'=>array(95,320,),'H45'=>array(96,152,153,163,249,250,403,),'H50'=>array(142,185,280,),'H10'=>array(31,43,69,70,),'H17'=>array(13,25,26,27,29,47,48,50,),'H23'=>array(49,54,94,),'H24'=>array(51,161,),'H28'=>array(62,247,),'H29'=>array(11,156,174,176,248,),'H51'=>array(145,),'H9'=>array(413,),'H57'=>array(73,360,),'H59'=>array(38,56,278,292,400,406,),'H6'=>array(99,178,275,277,),'H14'=>array(22,23,24,44,45,46,90,311,387,),'H25'=>array(55,58,65,),'H32'=>array(6,67,68,260,265,412,),'H54'=>array(154,162,164,322,378,),'H56'=>array(257,377,411,),'H69'=>array(183,444,),'H58'=>array(319,),'H15'=>array(169,179,258,262,276,290,293,294,300,301,363,),'H16'=>array(30,39,40,93,98,155,166,168,381,),'H41'=>array(97,),'H63'=>array(390,),'H60'=>array(34,),'H64'=>array(399,),'H65'=>array(),'H66'=>array(267,),'H7'=>array(1,),'H11'=>array(20,53,64,),'H33'=>array(187,246,251,252,264,335,336,337,350,356,358,),'H38'=>array(79,88,357,),'H49'=>array(),'H8'=>array(7,9,59,63,140,167,),'H22'=>array(28,42,),'H61'=>array(376,),'H68'=>array(416,417,418,419,420,421,422,423,424,425,426,427,428,429,430,431,432,433,434,435,436,437,438,439,440,441,442,443,445,446,447,448,449,450,451,),),'GROUP'=>array(2=>array(0=>31,1=>43,2=>69,3=>70,4=>13,5=>25,6=>26,7=>27,8=>29,9=>47,10=>48,11=>50,12=>15,13=>150,14=>304,15=>307,),5=>array(0=>68,1=>265,2=>292,3=>360,4=>412,),66=>array(0=>12,1=>16,2=>65,3=>70,),84=>array(0=>166,1=>168,2=>267,3=>300,4=>319,),19=>array(0=>1,1=>9,2=>53,3=>64,),));

$HelpDesk_share_write_permission=array('ROLE'=>array('H27'=>array(60,61,74,75,141,147,181,259,362,364,404,),'H52'=>array(146,182,302,321,382,402,),'H55'=>array(165,173,180,361,401,),'H39'=>array(184,),'H2'=>array(32,186,),'H3'=>array(18,),'H12'=>array(37,41,52,91,),'H13'=>array(21,),'H67'=>array(80,),'H18'=>array(89,157,),'H19'=>array(10,33,76,77,78,129,131,175,207,308,),'H37'=>array(86,87,148,158,),'H46'=>array(100,101,102,103,105,106,108,109,110,111,112,113,114,116,117,118,119,120,121,122,123,124,125,126,127,128,130,132,133,134,135,136,137,138,139,211,213,216,217,221,222,223,225,229,231,232,235,237,242,244,245,256,271,282,284,306,313,316,323,324,325,326,327,332,334,366,367,373,374,375,386,388,391,392,393,408,410,),'H47'=>array(188,189,190,191,192,193,194,195,196,197,198,199,200,201,202,203,204,205,206,208,209,210,212,214,215,218,219,220,224,226,227,228,230,233,234,236,238,239,240,241,243,253,254,255,272,273,274,279,281,283,285,286,295,296,297,298,299,309,312,314,315,318,331,333,338,339,340,341,342,343,344,345,346,347,348,349,359,368,369,370,371,372,380,383,384,385,389,394,395,396,397,398,405,407,409,414,415,452,),'H62'=>array(104,),'H20'=>array(35,268,310,),'H21'=>array(17,57,),'H40'=>array(92,269,317,),'H53'=>array(160,),'H26'=>array(),'H30'=>array(),'H31'=>array(170,171,),'H42'=>array(12,16,),'H34'=>array(),'H35'=>array(71,107,303,),'H36'=>array(72,81,115,149,159,172,261,263,270,291,379,),'H4'=>array(15,150,304,307,),'H43'=>array(143,144,266,288,289,),'H44'=>array(95,320,),'H45'=>array(96,152,153,163,249,250,403,),'H50'=>array(142,185,280,),'H10'=>array(31,43,69,70,),'H17'=>array(13,25,26,27,29,47,48,50,),'H23'=>array(49,54,94,),'H24'=>array(51,161,),'H28'=>array(62,247,),'H29'=>array(11,156,174,176,248,),'H51'=>array(145,),'H9'=>array(413,),'H57'=>array(73,360,),'H59'=>array(38,56,278,292,400,406,),'H6'=>array(99,178,275,277,),'H14'=>array(22,23,24,44,45,46,90,311,387,),'H25'=>array(55,58,65,),'H32'=>array(6,67,68,260,265,412,),'H48'=>array(287,365,),'H54'=>array(154,162,164,322,378,),'H56'=>array(257,377,411,),'H69'=>array(183,444,),'H58'=>array(319,),'H15'=>array(169,179,258,262,276,290,293,294,300,301,363,),'H16'=>array(30,39,40,93,98,155,166,168,381,),'H41'=>array(97,),'H63'=>array(390,),'H60'=>array(34,),'H64'=>array(399,),'H65'=>array(),'H66'=>array(267,),'H7'=>array(1,),'H11'=>array(20,53,64,),'H33'=>array(187,246,251,252,264,335,336,337,350,356,358,),'H38'=>array(79,88,357,),'H49'=>array(),'H8'=>array(7,9,59,63,140,167,),'H22'=>array(28,42,),'H61'=>array(376,),'H68'=>array(416,417,418,419,420,421,422,423,424,425,426,427,428,429,430,431,432,433,434,435,436,437,438,439,440,441,442,443,445,446,447,448,449,450,451,),),'GROUP'=>array(2=>array(0=>31,1=>43,2=>69,3=>70,4=>13,5=>25,6=>26,7=>27,8=>29,9=>47,10=>48,11=>50,12=>15,13=>150,14=>304,15=>307,),5=>array(0=>68,1=>265,2=>292,3=>360,4=>412,),66=>array(0=>12,1=>16,2=>65,3=>70,),84=>array(0=>166,1=>168,2=>267,3=>300,4=>319,),19=>array(0=>1,1=>9,2=>53,3=>64,),));

$Emails_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Emails_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Campaigns_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Campaigns_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Quotes_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Quotes_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Quotes_SalesOrder_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Quotes_SalesOrder_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$PurchaseOrder_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$PurchaseOrder_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$SalesOrder_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$SalesOrder_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$SalesOrder_Invoice_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$SalesOrder_Invoice_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Invoice_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Invoice_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Documents_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Documents_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Products_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Products_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Vendors_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Vendors_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$ServiceContracts_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$ServiceContracts_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Services_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Services_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$SMSNotifier_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$SMSNotifier_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$Assets_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$Assets_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$ProjectMilestone_share_read_permission=array('ROLE'=>array('H19'=>array(10,33,76,77,78,129,131,175,207,308,),),'GROUP'=>array());

$ProjectMilestone_share_write_permission=array('ROLE'=>array('H19'=>array(10,33,76,77,78,129,131,175,207,308,),),'GROUP'=>array());

$ProjectTask_share_read_permission=array('ROLE'=>array('H19'=>array(10,33,76,77,78,129,131,175,207,308,),),'GROUP'=>array());

$ProjectTask_share_write_permission=array('ROLE'=>array('H19'=>array(10,33,76,77,78,129,131,175,207,308,),),'GROUP'=>array());

$Project_share_read_permission=array('ROLE'=>array('H19'=>array(10,33,76,77,78,129,131,175,207,308,),'H7'=>array(1,),'H33'=>array(187,246,251,252,264,335,336,337,350,356,358,),),'GROUP'=>array());

$Project_share_write_permission=array('ROLE'=>array('H19'=>array(10,33,76,77,78,129,131,175,207,308,),),'GROUP'=>array());

$ModComments_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$ModComments_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$TechnicalReceiving_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$TechnicalReceiving_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$TechnicalReleasing_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$TechnicalReleasing_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$SprayingReports_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$SprayingReports_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$FleetManagement_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$FleetManagement_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$WorkOrder_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$WorkOrder_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$MaterialsReceivingReport_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$MaterialsReceivingReport_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$RepairReceivingReport_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$RepairReceivingReport_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$FleetPORequest_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$FleetPORequest_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$AssetAccountability_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$AssetAccountability_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$SigatokaAssessment_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$SigatokaAssessment_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$OperationsAnalytics_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$OperationsAnalytics_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

$SMIAccomplishment_share_read_permission=array('ROLE'=>array(),'GROUP'=>array());

$SMIAccomplishment_share_write_permission=array('ROLE'=>array(),'GROUP'=>array());

?>