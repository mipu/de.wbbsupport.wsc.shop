{include file='header' __disableEncoding=true pageTitle='wbb.shop.review.list'}

<div class="section">
	<header class="boxHeadline">
		<h2>{lang}wbb.shop.review.list{/lang}</h2>
	</header>
	<div class="boxContainer">
		{if $successMessage}<p class="success">{$successMessage}</p>{/if}
		{if $errorMessage}<p class="error">{$errorMessage}</p>{/if}

		{if $objects|count}
			<table class="table">
				<thead>
					<tr>
						<th>{lang}wbb.shop.review.product{/lang}</th>
						<th>{lang}wbb.shop.review.user{/lang}</th>
						<th>{lang}wbb.shop.review.rating{/lang}</th>
						<th>{lang}wbb.shop.review.title{/lang}</th>
						<th>{lang}wbb.shop.review.date{/lang}</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					{foreach from=$objects item=review}
						<tr>
							<td><a href="{link controller='ProductDetail' id=$review->productID}{/link}">#{$review->productID}</a></td>
							<td>{user object=$review->getUserProfile() template='abbreviated'}</td>
							<td>{$review->rating}/5</td>
							<td>{$review->title}</td>
							<td>{time time=$review->time type='plainDate'}</td>
							<td class="columnButtons">
								{if $review->isDisabled}
									<form method="post" class="inline">
										{csrfToken}
										<button type="submit" name="enableReviewID" value="{$review->reviewID}" class="button small">{lang}wbb.shop.review.enable{/lang}</button>
									</form>
								{else}
									<form method="post" class="inline">
										{csrfToken}
										<button type="submit" name="disableReviewID" value="{$review->reviewID}" class="button small">{lang}wbb.shop.review.disable{/lang}</button>
									</form>
								{/if}
								<form method="post" class="inline" onsubmit="return confirm('{lang}wbb.shop.review.deleteConfirm{/lang}');">
									{csrfToken}
									<button type="submit" name="deleteReviewID" value="{$review->reviewID}" class="button small">{lang}wcf.global.button.delete{/lang}</button>
								</form>
							</td>
						</tr>
					{/foreach}
				</tbody>
			</table>
		{else}
			<p class="info">{lang}wbb.shop.review.none{/lang}</p>
		{/if}
	</div>
</div>

{include file='footer'}
