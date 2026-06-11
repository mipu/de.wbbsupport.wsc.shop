{include file='header' __disableEncoding=true}

<div class="section">
	<header class="boxHeadline">
		<h2>{$product->title} – {lang}wbb.shop.package.manage{/lang}</h2>
		<nav class="boxHeadlineNavigation">
			<a href="{link controller='ProductEdit' id=$product->productID}{/link}" class="button">{lang}wbb.shop.product.edit{/lang}</a>
			<a href="{link controller='ProductImage' id=$product->productID}{/link}" class="button">{lang}wbb.shop.image.manage{/lang}</a>
			<a href="{link controller='ProductList'}{/link}" class="button">{lang}wbb.shop.product.backToList{/lang}</a>
		</nav>
	</header>
	<div class="boxContainer">
		{if $successMessage}<p class="success">{$successMessage}</p>{/if}
		{if $errorMessage}<p class="error">{$errorMessage}</p>{/if}

		<dl>
			<dt>{lang}wbb.shop.product.productID{/lang}</dt>
			<dd><code>{$product->productID}</code></dd>
			<dt>{lang}wbb.shop.product.packageIdentifier{/lang}</dt>
			<dd>{if $product->packageIdentifier}<code>{$product->packageIdentifier}</code>{else}<em>{lang}wbb.shop.package.identifierPending{/lang}</em>{/if}</dd>
			<dt>{lang}wbb.shop.package.currentVersion{/lang}</dt>
			<dd>{if $latestVersion}<code>{$latestVersion}</code>{else}<em>{lang}wbb.shop.package.noVersion{/lang}</em>{/if}</dd>
			<dt>{lang}wbb.shop.product.price{/lang}</dt>
			<dd>{$product->getFormattedPrice()}</dd>
			<dt>{lang}wbb.shop.package.storagePath{/lang}</dt>
			<dd><code>{$storagePath}</code></dd>
		</dl>

		<h3>{lang}wbb.shop.package.uploadedFiles{/lang}</h3>
		{if $packageFiles|count}
			<table class="table">
				<thead>
					<tr>
						<th>{lang}wbb.shop.package.version{/lang}</th>
						<th>{lang}wbb.shop.package.filename{/lang}</th>
						<th>{lang}wbb.shop.package.filesize{/lang}</th>
						<th>{lang}wbb.shop.package.downloads{/lang}</th>
						<th>{lang}wbb.shop.package.isLatest{/lang}</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					{foreach from=$packageFiles item=file}
						<tr>
							<td><code>{$file->version}</code></td>
							<td>{$file->filename}</td>
							<td>{$file->getFormattedFilesize()}</td>
							<td>{$file->downloads}</td>
							<td>{if $file->isLatest}<span class="badge green">{lang}wbb.shop.package.latest{/lang}</span>{/if}</td>
							<td class="columnButtons">
								{if !$file->isLatest}
									<form method="post" class="inline">
										{csrfToken}
										<input type="hidden" name="setLatestFileID" value="{$file->fileID}">
										<button type="submit" class="button small">{lang}wbb.shop.package.setLatest{/lang}</button>
									</form>
								{/if}
								<form method="post" class="inline" data-confirm-message="{lang}wbb.shop.package.deleteConfirm{/lang}">
									{csrfToken}
									<input type="hidden" name="deleteFileID" value="{$file->fileID}">
									<button type="submit" class="button small">{lang}wcf.global.button.delete{/lang}</button>
								</form>
							</td>
						</tr>
					{/foreach}
				</tbody>
			</table>
		{else}
			<p class="info">{lang}wbb.shop.package.noFiles{/lang}</p>
		{/if}

		<h3>{lang}wbb.shop.package.upload{/lang}</h3>
		<form method="post" enctype="multipart/form-data">
			{csrfToken}
			<dl>
				<dt>{lang}wbb.shop.package.file{/lang}</dt>
				<dd>
					<input type="file" name="packageFile" accept=".tar,.tar.gz,.tgz,application/gzip,application/x-gzip,application/x-tar" required>
					<small>{lang}wbb.shop.package.file.description{/lang}</small>
				</dd>
				<dt></dt>
				<dd>
					<label><input type="checkbox" name="setAsLatest" value="1" checked> {lang}wbb.shop.package.setAsLatest{/lang}</label>
				</dd>
			</dl>
			<button type="submit" name="uploadPackage" value="1" class="button primary">{lang}wbb.shop.package.uploadButton{/lang}</button>
		</form>
	</div>
</div>

{include file='footer'}
