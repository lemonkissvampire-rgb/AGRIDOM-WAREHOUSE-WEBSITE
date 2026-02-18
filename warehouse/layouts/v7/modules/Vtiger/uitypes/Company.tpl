{*<!--
/*********************************************************************************
  ** The contents of this file are subject to the vtiger CRM Public License Version 1.0
   * ("License"); You may not use this file except in compliance with the License
   * The Original Code is: vtiger CRM Open Source
   * The Initial Developer of the Original Code is vtiger.
   * Portions created by vtiger are Copyright (C) vtiger.
   * All Rights Reserved.
  *
 ********************************************************************************/
-->*}
{strip}
	{assign var=FIELD_INFO value=$FIELD_MODEL->getFieldInfo()}
	{assign var=FIELD_VALUE value=$FIELD_MODEL->get('fieldvalue')}
	{assign var=UI_TYPE_MODEL value=$FIELD_MODEL->getUITypeModel()}
	{assign var=COMPANIES value=$UI_TYPE_MODEL->getCompanies()}

	{if $FIELD_VALUE eq ''}
		{assign var=FIELD_VALUE value=''}
	{/if}
	<select class="inputElement select2" type="company" data-fieldtype="company" data-fieldname="{$FIELD_MODEL->getFieldName()}" data-name="{$FIELD_MODEL->getFieldName()}" name="{$FIELD_MODEL->getFieldName()}" 
            {if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if} >
		{foreach $COMPANIES as $company}
			<option value="{$company['id']}" {if $FIELD_VALUE == $company['id']}selected{/if}>
				{$company['name']}
			</option>
		{/foreach}
	</select>
{/strip}
