{include file='header' __disableEncoding=true}



<div class="section">

	<header class="boxHeadline">

		<h2>{$product->title} – {lang}wbb.shop.image.manage{/lang}</h2>

		<nav class="boxHeadlineNavigation">

			<a href="{link controller='ProductEdit' id=$product->productID}{/link}" class="button">{lang}wbb.shop.product.edit{/lang}</a>

			<a href="{link controller='ProductPackage' id=$product->productID}{/link}" class="button">{lang}wbb.shop.package.manage{/lang}</a>

			<a href="{link controller='ProductList'}{/link}" class="button">{lang}wbb.shop.product.backToList{/lang}</a>

		</nav>

	</header>

	<div class="boxContainer">

		{if $successMessage}<p class="success">{$successMessage}</p>{/if}

		{if $errorMessage}<p class="error">{$errorMessage}</p>{/if}



		<dl>

			<dt>{lang}wbb.shop.image.storagePath{/lang}</dt>

			<dd><code>{$storagePath}</code></dd>

		</dl>



		<h3>{lang}wbb.shop.image.uploadedFiles{/lang}</h3>

		{if $productImages|count}

			<table class="table">

				<thead>

					<tr>

						<th>{lang}wbb.shop.image.preview{/lang}</th>

						<th>{lang}wbb.shop.image.type{/lang}</th>

						<th>{lang}wbb.shop.image.title{/lang}</th>

						<th>{lang}wbb.shop.image.filesize{/lang}</th>

						<th>{lang}wbb.shop.image.isCover{/lang}</th>

						<th></th>

					</tr>

				</thead>

				<tbody>

					{foreach from=$productImages item=image}

						<tr>

							<td><img src="{$image->getUrl()}" alt="{$image->title}" style="max-width:120px;max-height:80px;"></td>

							<td>{lang}wbb.shop.image.type.{$image->imageType}{/lang}</td>

							<td>{if $image->title}{$image->title}{else}{$image->originalFilename}{/if}</td>

							<td>{$image->getFormattedFilesize()}</td>

							<td>{if $image->isCover}<span class="badge green">{lang}wbb.shop.image.cover{/lang}</span>{/if}</td>

							<td class="columnButtons">

								{if !$image->isCover}

									<form method="post" class="inline">

										{csrfToken}

										<input type="hidden" name="setCoverImageID" value="{$image->imageID}">

										<button type="submit" class="button small">{lang}wbb.shop.image.setCover{/lang}</button>

									</form>

								{/if}

								<form method="post" class="inline" data-confirm-message="{lang}wbb.shop.image.deleteConfirm{/lang}">

									{csrfToken}

									<input type="hidden" name="deleteImageID" value="{$image->imageID}">

									<button type="submit" class="button small">{lang}wcf.global.button.delete{/lang}</button>

								</form>

							</td>

						</tr>

					{/foreach}

				</tbody>

			</table>

		{else}

			<p class="info">{lang}wbb.shop.image.noFiles{/lang}</p>

		{/if}



		<h3>{lang}wbb.shop.image.upload{/lang}</h3>

		<form method="post" enctype="multipart/form-data">

			{csrfToken}

			<dl>

				<dt>{lang}wbb.shop.image.file{/lang}</dt>

				<dd>

					<input type="file" name="imageFile" accept="image/jpeg,image/png,image/gif,image/webp,image/svg+xml" required>

					<small>{lang}wbb.shop.image.file.description{/lang}</small>

				</dd>

				<dt>{lang}wbb.shop.image.type{/lang}</dt>

				<dd>

					<select name="imageType">

						<option value="cover">{lang}wbb.shop.image.type.cover{/lang}</option>

						<option value="screenshot">{lang}wbb.shop.image.type.screenshot{/lang}</option>

						<option value="gallery" selected>{lang}wbb.shop.image.type.gallery{/lang}</option>

						<option value="icon">{lang}wbb.shop.image.type.icon{/lang}</option>

					</select>

				</dd>

				<dt>{lang}wbb.shop.image.title{/lang}</dt>

				<dd>

					<input type="text" name="imageTitle" maxlength="255" class="long">

				</dd>

				<dt></dt>

				<dd>

					<label><input type="checkbox" name="setAsCover" value="1"> {lang}wbb.shop.image.setAsCover{/lang}</label>

				</dd>

			</dl>

			<button type="submit" name="uploadImage" value="1" class="button primary">{lang}wbb.shop.image.uploadButton{/lang}</button>

		</form>

	</div>

</div>



{include file='footer'}

