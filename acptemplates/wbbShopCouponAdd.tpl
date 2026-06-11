{if $action == 'add'}{include file='header' __disableEncoding=true pageTitle='wbb.shop.coupon.add'}{else}{include file='header' __disableEncoding=true pageTitle='wbb.shop.coupon.edit'}{/if}

<div class="section">
	<header class="boxHeadline">
		<h2>{if $action == 'add'}{lang}wbb.shop.coupon.add{/lang}{else}{lang}wbb.shop.coupon.edit{/lang}{/if}</h2>
		<nav class="boxHeadlineNavigation">
			<a href="{link controller='CouponList'}{/link}" class="button">{lang}wcf.acp.menu.link.wbb.shop.coupon.list{/lang}</a>
		</nav>
	</header>
	<div class="boxContainer">
		{unsafe:$form->getHtml()}
	</div>
</div>

{include file='footer'}
