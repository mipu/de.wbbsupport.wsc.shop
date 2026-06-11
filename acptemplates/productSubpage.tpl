{include file='header' __disableEncoding=true}



<div class="section">

	<header class="boxHeadline">

		<h2>{$product->title} – {lang}wbb.shop.subpage.manage{/lang}</h2>

		<nav class="boxHeadlineNavigation">

			<a href="{link controller='ProductEdit' id=$product->productID}{/link}" class="button">{lang}wbb.shop.product.edit{/lang}</a>

			<a href="{link controller='ProductFeature' id=$product->productID}{/link}" class="button">{lang}wbb.shop.feature.manage{/lang}</a>

			<a href="{link controller='ProductList'}{/link}" class="button">{lang}wbb.shop.product.backToList{/lang}</a>

		</nav>

	</header>

	<div class="boxContainer">

		{if $successMessage}<p class="success">{$successMessage}</p>{/if}

		{if $errorMessage}<p class="error">{$errorMessage}</p>{/if}



		<h3>{lang}wbb.shop.subpage.list{/lang}</h3>

		{if $subpages|count}

			<table class="table">

				<thead>

					<tr>

						<th>{lang}wbb.shop.subpage.title{/lang}</th>

						<th>{lang}wbb.shop.subpage.slug{/lang}</th>

						<th>{lang}wbb.shop.subpage.showOrder{/lang}</th>

						<th>{lang}wbb.shop.subpage.status{/lang}</th>

						<th></th>

					</tr>

				</thead>

				<tbody>

					{foreach from=$subpages item=page}

						<tr>

							<td>{$page->title}</td>

							<td><code>{$page->slug}</code></td>

							<td>{$page->showOrder}</td>

							<td>{if $page->isDisabled}<span class="badge red">{lang}wbb.shop.subpage.status.disabled{/lang}</span>{else}<span class="badge green">{lang}wbb.shop.subpage.status.active{/lang}</span>{/if}</td>

							<td class="columnButtons">

								<a href="{link controller='ProductSubpage' id=$product->productID editPage={$page->pageID}{/link}" class="button small">{lang}wcf.global.button.edit{/lang}</a>

								<form method="post" class="inline" data-confirm-message="{lang}wbb.shop.subpage.deleteConfirm{/lang}">

									{csrfToken}

									<input type="hidden" name="deletePageID" value="{$page->pageID}">

									<button type="submit" class="button small">{lang}wcf.global.button.delete{/lang}</button>

								</form>

							</td>

						</tr>

					{/foreach}

				</tbody>

			</table>

		{else}

			<p class="info">{lang}wbb.shop.subpage.none{/lang}</p>

		{/if}



		<h3>{if $editPageID}{lang}wbb.shop.subpage.edit{/lang}{else}{lang}wbb.shop.subpage.add{/lang}{/if}</h3>

		<form method="post">

			{csrfToken}

			{if $editPageID}
				<input type="hidden" name="updatePageID" value="{$editPageID}">
			{else}
				<input type="hidden" name="addSubpage" value="1">
			{/if}
			<dl>
				<dt>{lang}wbb.shop.subpage.title{/lang}</dt>
				<dd><input type="text" name="title" class="long" required value="{if $editPage}{$editPage->title}{/if}"></dd>
				<dt>{lang}wbb.shop.subpage.slug{/lang}</dt>
				<dd>
					<input type="text" name="slug" class="long" value="{if $editPage}{$editPage->slug}{/if}">
					<small>{lang}wbb.shop.subpage.slug.description{/lang}</small>
				</dd>
				<dt>{lang}wbb.shop.subpage.content{/lang}</dt>
				<dd><textarea name="content" id="subpageContent" rows="12" class="long wysiwygTextarea">{if $editPage}{$editPage->content}{/if}</textarea></dd>
				<dt>{lang}wbb.shop.subpage.showOrder{/lang}</dt>
				<dd><input type="number" name="showOrder" min="0" value="{if $editPage}{$editPage->showOrder}{else}0{/if}"></dd>
				<dt></dt>
				<dd><label><input type="checkbox" name="isDisabled" value="1"{if $editPage && $editPage->isDisabled} checked{/if}> {lang}wbb.shop.subpage.isDisabled{/lang}</label></dd>

			</dl>

			<button type="submit" class="button primary">{lang}wcf.global.button.submit{/lang}</button>

		</form>

	</div>

</div>



{include file='footer'}

{include application='wcf' file='shared_wysiwyg' wysiwygSelector='subpageContent'}

