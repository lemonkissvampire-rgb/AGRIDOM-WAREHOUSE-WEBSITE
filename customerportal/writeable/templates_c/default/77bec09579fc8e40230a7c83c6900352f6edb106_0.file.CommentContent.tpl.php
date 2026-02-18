<?php
/* Smarty version 3.1.39, created on 2025-10-14 04:38:38
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Portal\partials\CommentContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68edb7ae0539f2_40789019',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '77bec09579fc8e40230a7c83c6900352f6edb106' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Portal\\partials\\CommentContent.tpl',
      1 => 1760409504,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68edb7ae0539f2_40789019 (Smarty_Internal_Template $_smarty_tpl) {
?>

    <div class="row" ng-if="record.Status.toUpperCase()!=='CLOSED'">
        <div class="col-lg-10 col-md-10 col-sm-8 col-xs-8">
            <form ng-submit="addComment(commentForm.$valid)" name="commentForm" novalidate="novalidate">
                <textarea msd-elastic style="resize:none;" name="comment" ng-model="newcomment.commentcontent" class="form-control text-left" placeholder="{{'Add your comment here'|translate}}..." rows="3" ng-required="true"></textarea>
                <span ng-if="!commentForm.$valid && commentValidate" class="text-danger">This field is required.</span>
                <br>
                <button type="submit" ng-disabled="savingComment" class="btn btn-success pull-right">{{'Submit'|translate}}</button>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10 col-md-10 col-sm-8 col-xs-8 comment-list">
            <div class="row " ng-repeat="comment in comments | orderBy:'createdtime':true |limitTo:comments.length">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <p class="usertitle commnet-owner" style="margin-left:10px; word-wrap:break-word; overflow-wrap:break-word; white-space:normal;">
                        <b class="uname" ng-if="comment.creator.label!=='' && !comment.customer.label">{{comment.creator.label}}&nbsp;</b>
                        <b class="uname" ng-if="comment.customer.label">{{comment.customer.label}}&nbsp;</b>
                        <small class="utime">{{comment.createdtime}}</small>
                    </p>
                    <p style="margin-left:20px; word-wrap:break-word; overflow-wrap:break-word; white-space:normal;">{{comment.commentcontent}}</p>
                </div>
            </div>
            <a ng-if="!commentsLoaded && !noComments" ng-click="loadCommentsPage(commentPageNo)" style="margin-left:10px">{{'more'|translate}}...</a>
            <p ng-if="commentsLoaded" class="text-muted" style="margin-left:10px">{{'No more comments'|translate}}</p>
            <p ng-if="!commentsLoaded && noComments" class="text-muted" style="margin-left:10px">{{'No comments'|translate}}</p>
        </div>
    </div>

<?php }
}
