<?php
/* Smarty version 3.1.39, created on 2025-10-16 10:35:18
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Invoice\partials\HitPayRedirect.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68f0ae4674b594_17369041',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a71eee860103ac2bb9d8a7d1c51cfac996f5e13d' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Invoice\\partials\\HitPayRedirect.tpl',
      1 => 1760601871,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68f0ae4674b594_17369041 (Smarty_Internal_Template $_smarty_tpl) {
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Success</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #d4fc79, #96e6a1);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .checkmark {
            font-size: 100px;
            color: #4CAF50;
        }
        h1 {
            color: #333;
            margin-top: 20px;
        }
        p {
            font-size: 18px;
            color: #555;
        }
        .btn {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            font-size: 16px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container" style="width:70%">
        <div class="checkmark">✔</div>
        <h1>Thank You!</h1>
        <p>We will Process your Payment soon</p>
        <a href="<?php echo $_smarty_tpl->tpl_vars['GO_BACK_URL']->value;?>
" class="btn">Go Back to Invoice</a>
    </div>
</body>
</html>
<?php }
}
