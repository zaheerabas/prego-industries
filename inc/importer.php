<?php
/**
 * Tools → Prego Setup: one-click setup, Alibaba catalog import, legacy redirects.
 * The catalog arrives from the Alibaba store tab via window.postMessage (no server scraping).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
	add_management_page( 'Prego Setup', 'Prego Setup', 'manage_options', 'prego-setup', 'prego_admin_page' );
} );

function prego_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	if ( isset( $_POST['prego_redirects_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['prego_redirects_nonce'] ), 'prego_redirects' ) ) {
		update_option( 'prego_redirects', sanitize_textarea_field( wp_unslash( isset( $_POST['prego_redirects'] ) ? $_POST['prego_redirects'] : '' ) ) );
		echo '<div class="notice notice-success"><p>Redirects saved.</p></div>';
	}
	$nonce = wp_create_nonce( 'prego_admin' );
	$count = (int) wp_count_posts( 'product' )->publish;
	?>
	<div class="wrap" id="prego-admin">
		<h1>Prego Setup</h1>
		<div class="card" style="max-width:920px">
			<h2>1. Site setup</h2>
			<p>Creates pages (Home, About + policies, OEM &amp; Private Label, Contact, News), sets the homepage, permalinks, WooCommerce catalog mode, Yoast basics and menus. Safe to run again; existing pages are kept.</p>
			<p><button class="button button-primary" id="pg-setup">Run setup</button> <span id="pg-setup-out"></span></p>
		</div>
		<div class="card" style="max-width:920px">
			<h2>2. Import Alibaba catalog</h2>
			<p>Products published now: <strong id="pg-count"><?php echo (int) $count; ?></strong>. Keep this tab open while importing. Already-imported products are skipped, so you can stop and resume.</p>
			<p id="pg-imp-state"><em>Waiting for catalog data from the Alibaba tab…</em></p>
			<p>
				<label><input type="checkbox" id="pg-imgs" checked> Download product images into the media library</label>
			</p>
			<p><button class="button button-primary" id="pg-start" disabled>Start import</button> <button class="button" id="pg-pause" disabled>Pause</button> <button class="button" id="pg-finish">Finish (category images + menu)</button></p>
			<div style="background:#e2e8f0;height:14px;border-radius:7px;overflow:hidden;max-width:880px"><div id="pg-bar" style="height:100%;width:0;background:#1d3fbf;transition:width .3s"></div></div>
			<p id="pg-prog"></p>
			<details><summary>Paste catalog JSON manually</summary><textarea id="pg-json" rows="5" style="width:100%"></textarea><p><button class="button" id="pg-load">Load JSON</button></p></details>
			<pre id="pg-log" style="max-height:260px;overflow:auto;background:#0f172a;color:#cbd5e1;padding:12px;font-size:12px;white-space:pre-wrap"></pre>
		</div>
		<div class="card" style="max-width:920px" id="pg-gallery">
		<h2>4. Product photo galleries</h2>
		<p>Adds every Alibaba photo of each product to its gallery, in the branded template. The Alibaba tab that opened this page sends the photo lists; keep both tabs open. Finished products are skipped, so it can be stopped and resumed.</p>
		<p id="pg-g-state"><em>Waiting for the Alibaba tab…</em></p>
		<div style="background:#e2e8f0;height:14px;border-radius:7px;overflow:hidden;max-width:880px"><div id="pg-g-bar" style="height:100%;width:0;background:#1d3fbf;transition:width .3s"></div></div>
		<p id="pg-g-prog"></p>
		<pre id="pg-g-log" style="max-height:200px;overflow:auto;background:#0f172a;color:#cbd5e1;padding:12px;font-size:12px;white-space:pre-wrap"></pre>
	</div>
	<div class="card" style="max-width:920px">
			<h2>3. Legacy redirects (301)</h2>
			<p>Built-in rules already cover the old <code>/about/Return-&amp;-Refund-Policy/</code> and other <code>/about/…</code>, <code>.html</code> and <code>contact/products</code> URLs. Add extra old URLs from Google Search Console here, one per line: <code>/old-path/ /new-path/</code></p>
			<form method="post">
				<?php wp_nonce_field( 'prego_redirects', 'prego_redirects_nonce' ); ?>
				<textarea name="prego_redirects" rows="6" style="width:100%;font-family:monospace"><?php echo esc_textarea( get_option( 'prego_redirects', '' ) ); ?></textarea>
				<p><button class="button">Save redirects</button></p>
			</form>
		</div>
	</div>
	<script>
	(function(){
		var AJ=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, NONCE=<?php echo wp_json_encode( $nonce ); ?>;
		var $=function(id){return document.getElementById(id);}, data=null, running=false, idx=0, done=0, skipped=0, failed=0;
		function log(m){var l=$('pg-log');l.textContent+=m+'\n';l.scrollTop=l.scrollHeight;}
		function post(action,payload){var fd=new FormData();fd.append('action',action);fd.append('nonce',NONCE);if(payload)fd.append('payload',JSON.stringify(payload));return fetch(AJ,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json();});}
		function setData(d,src){
			if(!d||!d.products||!d.products.length){return false;}
			data=d; try{localStorage.setItem('prego_catalog',JSON.stringify(d));}catch(e){}
			idx=parseInt(localStorage.getItem('prego_idx')||'0',10)||0; if(src!=='storage'){idx=0;}
			$('pg-imp-state').innerHTML='<strong>'+d.products.length+'</strong> products and <strong>'+(d.cats||[]).length+'</strong> categories received ('+src+').';
			$('pg-start').disabled=false; return true;
		}
		try{var saved=localStorage.getItem('prego_catalog'); if(saved){setData(JSON.parse(saved),'storage');}}catch(e){}
		window.addEventListener('message',function(e){
			if(!/^https:\/\/([a-z0-9-]+\.)*alibaba\.com$/.test(e.origin)){return;}
			var d=e.data; if(!d||d.type!=='prego-import'){return;}
			if(setData(d,'Alibaba tab')){ e.source.postMessage({type:'prego-ack',count:d.products.length},e.origin); log('Received '+d.products.length+' products from '+e.origin); }
		});
		if(window.opener){ try{window.opener.postMessage({type:'prego-ready'},'*');}catch(e){} }
		$('pg-load').onclick=function(){try{setData(JSON.parse($('pg-json').value),'pasted');}catch(e){alert('Invalid JSON');}};
		$('pg-setup').onclick=function(){var b=this;b.disabled=true;$('pg-setup-out').textContent='Working…';post('prego_setup').then(function(r){$('pg-setup-out').textContent=r.success?'Done: '+r.data.join(' · '):'Error: '+JSON.stringify(r.data);b.disabled=false;}).catch(function(e){$('pg-setup-out').textContent='Error '+e;b.disabled=false;});};
		function progress(){var n=data.products.length;$('pg-bar').style.width=(100*idx/n).toFixed(1)+'%';$('pg-prog').textContent=idx+' / '+n+' processed · '+done+' created · '+skipped+' skipped · '+failed+' failed';try{localStorage.setItem('prego_idx',String(idx));}catch(e){}}
		function batch(){
			if(!running){return;}
			if(idx>=data.products.length){running=false;log('All products processed. Finishing…');finish();return;}
			var size=$('pg-imgs').checked?3:15, chunk=data.products.slice(idx,idx+size);
			post('prego_import_products',{items:chunk,images:$('pg-imgs').checked?1:0}).then(function(r){
				if(!r.success){throw new Error(JSON.stringify(r.data));}
				r.data.forEach(function(x){ if(x.s==='created'){done++;} else if(x.s==='skip'){skipped++;} else {failed++; log('✗ '+x.id+' '+(x.e||''));} });
				idx+=chunk.length; progress(); setTimeout(batch,150);
			}).catch(function(e){log('Batch error at '+idx+': '+e+' — retrying in 5s');setTimeout(batch,5000);});
		}
		$('pg-start').onclick=function(){
			if(!data){return;} running=true; this.disabled=true; $('pg-pause').disabled=false;
			log('Creating categories…');
			post('prego_import_cats',{cats:data.cats||[]}).then(function(r){ if(!r.success){throw new Error(JSON.stringify(r.data));} log('Categories ready: '+r.data.count); progress(); batch(); })
			.catch(function(e){log('Category error: '+e);running=false;$('pg-start').disabled=false;});
		};
		$('pg-pause').onclick=function(){running=!running;this.textContent=running?'Pause':'Resume';if(running){batch();}};
		function finish(){post('prego_import_finish').then(function(r){log(r.success?('Finished: '+r.data.log.join(' · ')+' · '+r.data.count+' products live'):('Finish error '+JSON.stringify(r.data)));if(r.success){$('pg-count').textContent=r.data.count;}});}
		$('pg-finish').onclick=finish;
	})();
	</script>
	<script>
	(function(){
		var AJ=<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>, NONCE=<?php echo wp_json_encode( $nonce ); ?>;
		var $=function(id){return document.getElementById(id);}, q=[], busy=0, WORKERS=2, total=0, src=null, srcOrigin='', s={done:0,photos:0,skip:0,fail:0}, mode='';
		function log(m){var l=$('pg-g-log');l.textContent+=m+'\n';l.scrollTop=l.scrollHeight;}
		function post(action,payload){var fd=new FormData();fd.append('action',action);fd.append('nonce',NONCE);if(payload)fd.append('payload',JSON.stringify(payload));return fetch(AJ,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json();});}
		function report(){var n=s.done+s.skip+s.fail;$('pg-g-bar').style.width=(total?100*n/total:0).toFixed(1)+'%';$('pg-g-prog').textContent=n+' / '+total+' products · '+s.photos+' photos added · '+s.skip+' skipped · '+s.fail+' failed · '+q.length+' queued';if(src){src.postMessage({type:'prego-gallery-progress',n:n,total:total,s:s,queue:q.length},srcOrigin);}}
		function run(){
			while(busy<WORKERS&&q.length){
				(function(chunk){busy++;
					post('prego_gallery_import',{items:chunk,redo:'redo'===mode?1:0}).then(function(r){
						if(!r||!r.success){throw new Error(JSON.stringify(r&&r.data));}
						r.data.forEach(function(x){if(typeof x.r==='number'){s.done++;s.photos+=x.r;}else if(x.r==='skip'){s.skip++;}else{s.fail++;log('✗ '+x.aid+' '+x.r);}});
						busy--;report();run();
					}).catch(function(e){log('Batch error: '+e+' — retrying in 5s');q=chunk.concat(q);busy--;setTimeout(run,5000);});
				})(q.splice(0,2));
			}
		}
		window.addEventListener('message',function(e){
			if(!/^https:\/\/([a-z0-9-]+\.)*alibaba\.com$/.test(e.origin)){return;}
			var d=e.data||{};
			if(d.type==='prego-gallery-hello'){
				src=e.source;srcOrigin=e.origin;mode='redo'===d.mode?'redo':'';
				post('prego_gallery_todo',{mode:mode}).then(function(r){total=r.data.items.length;$('pg-g-state').innerHTML='<strong>'+total+'</strong> products need photos. Free disk space: '+r.data.free+'.';report();src.postMessage({type:'prego-gallery-todo',items:r.data.items,free:r.data.free},srcOrigin);});
			}
			if(d.type==='prego-gallery'&&d.items){q=q.concat(d.items);report();run();}
		});
	})();
	</script>
	<?php
}

function prego_admin_guard() {
	check_ajax_referer( 'prego_admin', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) { wp_send_json_error( 'forbidden', 403 ); }
	$p = isset( $_POST['payload'] ) ? json_decode( wp_unslash( $_POST['payload'] ), true ) : array(); // phpcs:ignore
	return is_array( $p ) ? $p : array();
}

add_action( 'wp_ajax_prego_brand_assets', function () {
	$p   = prego_admin_guard();
	$log = array();
	$id  = function ( $k ) use ( $p ) { return isset( $p[ $k ] ) ? absint( $p[ $k ] ) : 0; };
	if ( $id( 'logo' ) ) { set_theme_mod( 'custom_logo', $id( 'logo' ) ); $log[] = 'logo'; }
	if ( $id( 'footer' ) ) { set_theme_mod( 'prego_footer_logo', $id( 'footer' ) ); $log[] = 'footer logo'; }
	if ( $id( 'icon' ) ) { update_option( 'site_icon', $id( 'icon' ) ); $log[] = 'site icon'; }
	if ( defined( 'WPSEO_VERSION' ) ) {
		$t = get_option( 'wpseo_titles', array() );
		if ( $id( 'logo' ) ) { $t['company_logo'] = wp_get_attachment_url( $id( 'logo' ) ); $t['company_logo_id'] = $id( 'logo' ); }
		update_option( 'wpseo_titles', $t );
		if ( $id( 'og' ) ) {
			$s = get_option( 'wpseo_social', array() );
			$s['og_default_image']    = wp_get_attachment_url( $id( 'og' ) );
			$s['og_default_image_id'] = $id( 'og' );
			$s['opengraph']           = true;
			update_option( 'wpseo_social', $s );
			$log[] = 'social image';
		}
		$log[] = 'yoast org logo';
	}
	wp_send_json_success( $log );
} );

add_action( 'wp_ajax_prego_setup', function () {
	prego_admin_guard();
	wp_send_json_success( prego_run_setup() );
} );

function prego_cat_description( $name ) {
	return sprintf( '%1$s manufactured to order by Prego Industries in Sialkot, Pakistan — add your logo, labels, colours and size range. OEM and private label available; request a quote for samples or bulk orders.', $name );
}

add_action( 'wp_ajax_prego_import_cats', function () {
	$p    = prego_admin_guard();
	$cats = isset( $p['cats'] ) ? $p['cats'] : array();
	$map  = get_option( 'prego_gid_map', array() );
	$left = $cats; $guard = 0;
	// Create parents before children (several passes).
	while ( $left && $guard++ < 6 ) {
		$next = array();
		foreach ( $left as $c ) {
			$gid    = (string) $c['gid'];
			$pgid   = isset( $c['parent'] ) ? (string) $c['parent'] : '0';
			$parent = 0;
			if ( '0' !== $pgid && '' !== $pgid ) {
				if ( empty( $map[ $pgid ] ) ) { $next[] = $c; continue; }
				$parent = (int) $map[ $pgid ];
			}
			if ( ! empty( $map[ $gid ] ) && get_term( (int) $map[ $gid ], 'product_cat' ) ) { continue; }
			$name = trim( preg_replace( '/\s+/', ' ', str_replace( '_', ' ', sanitize_text_field( $c['name'] ) ) ) );
			$name = ucwords( $name );
			$slug = sanitize_title( $name );
			if ( term_exists( $slug, 'product_cat' ) && $parent ) {
				$ps   = get_term( $parent, 'product_cat' );
				$slug = sanitize_title( $ps->slug . '-' . $name );
			}
			$t = wp_insert_term( $name, 'product_cat', array( 'parent' => $parent, 'slug' => $slug, 'description' => prego_cat_description( $name ) ) );
			if ( is_wp_error( $t ) ) {
				$existing = $t->get_error_data( 'term_exists' );
				if ( ! $existing ) { continue; }
				$tid = (int) $existing;
			} else {
				$tid = (int) $t['term_id'];
			}
			update_term_meta( $tid, '_alibaba_gid', $gid );
			$map[ $gid ] = $tid;
		}
		$left = $next;
	}
	update_option( 'prego_gid_map', $map, false );
	wp_send_json_success( array( 'count' => count( $map ) ) );
} );

function prego_find_by_alibaba_id( $aid ) {
	global $wpdb;
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT pm.post_id FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key='_alibaba_id' AND pm.meta_value=%s AND p.post_type='product' AND p.post_status NOT IN ('trash','auto-draft') ORDER BY pm.post_id ASC LIMIT 1", (string) $aid ) );
}

function prego_product_description( $title, $cat, $moq ) {
	$rows = array(
		'Minimum order' => $moq ? $moq : 'On request',
		'Category'      => $cat,
		'Customisation' => 'Logo (print or embroidery), colours, fabric, size range, neck labels, hang tags and packaging',
		'Service'       => 'OEM, private label and design',
		'Samples'       => 'Available before bulk production',
		'Delivery'      => 'FOB, EXW or express courier — worldwide',
		'Payment'       => 'T/T',
	);
	$html  = '<p>' . esc_html( $title ) . ', made to order at the Prego Industries factory in Sialkot. Choose the fabric, colours and size range and add your own logo, labels and packaging.</p>';
	$html .= '<h3>Order details</h3><table><tbody>';
	foreach ( $rows as $k => $v ) { $html .= '<tr><th>' . esc_html( $k ) . '</th><td>' . esc_html( $v ) . '</td></tr>'; }
	$html .= '</tbody></table>';
	$html .= '<p>Send your quantities, sizes and artwork with the <strong>Request a quote</strong> button and we will reply within 24 hours.</p>';
	return $html;
}

add_action( 'wp_ajax_prego_import_products', function () {
	$p      = prego_admin_guard();
	$items  = isset( $p['items'] ) ? (array) $p['items'] : array();
	$images = ! empty( $p['images'] );
	$map    = get_option( 'prego_gid_map', array() );
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	@set_time_limit( 120 ); // phpcs:ignore
	wp_defer_term_counting( true );
	$out = array();

	foreach ( $items as $it ) {
		$aid = isset( $it['id'] ) ? preg_replace( '/\D/', '', (string) $it['id'] ) : '';
		if ( ! $aid ) { $out[] = array( 'id' => '', 's' => 'fail', 'e' => 'no id' ); continue; }
		$existing = prego_find_by_alibaba_id( $aid );
		if ( $existing && ( ! $images || has_post_thumbnail( $existing ) ) ) { $out[] = array( 'id' => $aid, 's' => 'skip' ); continue; }
		try {
			$title = prego_clean_title( isset( $it['t'] ) ? $it['t'] : '' );
			$moq   = sanitize_text_field( isset( $it['m'] ) ? $it['m'] : '' );
			$gid   = isset( $it['g'] ) ? (string) $it['g'] : '';
			$cat   = ! empty( $map[ $gid ] ) ? (int) $map[ $gid ] : 0;
			$catn  = $cat ? get_term( $cat, 'product_cat' )->name : '';
			if ( $existing ) {
				$pid = $existing;
			} else {
				$product = new WC_Product_Simple();
				$product->set_name( $title );
				$product->set_slug( sanitize_title( wp_trim_words( $title, 9, '' ) ) );
				$product->set_status( 'publish' );
				$product->set_catalog_visibility( 'visible' );
				$product->set_description( prego_product_description( $title, $catn, $moq ) );
				$product->set_short_description( sprintf( 'Custom %1$s with your logo and labels. MOQ: %2$s. OEM / private label available.', $catn ? strtolower( $catn ) : 'apparel', $moq ? $moq : 'on request' ) );
				$product->set_reviews_allowed( false );
				if ( $cat ) { $product->set_category_ids( array( $cat ) ); }
				try { $product->set_sku( 'PI-' . $aid ); } catch ( Exception $e ) { /* duplicate SKU – leave empty */ }
				$product->update_meta_data( '_alibaba_id', $aid );
				$product->update_meta_data( '_prego_moq', $moq );
				if ( ! empty( $it['u'] ) ) { $product->update_meta_data( '_alibaba_url', esc_url_raw( 'https:' . preg_replace( '#^https?:#', '', $it['u'] ) ) ); }
				$pid = $product->save();
			}
			if ( $images && ! empty( $it['i'] ) && 0 === strpos( $it['i'], 'https://' ) && ! has_post_thumbnail( $pid ) ) {
				$url = esc_url_raw( $it['i'] );
				$tmp = download_url( $url, 45 );
				if ( ! is_wp_error( $tmp ) ) {
					$ext  = strtolower( pathinfo( wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
					$ext  = in_array( $ext, array( 'jpg', 'jpeg', 'png', 'webp' ), true ) ? $ext : 'jpg';
					$file = array( 'name' => sanitize_title( wp_trim_words( $title, 8, '' ) ) . '.' . $ext, 'tmp_name' => $tmp );
					$att  = media_handle_sideload( $file, $pid, $title );
					if ( is_wp_error( $att ) ) { @unlink( $tmp ); } else { // phpcs:ignore
						set_post_thumbnail( $pid, $att );
						update_post_meta( $att, '_wp_attachment_image_alt', $title );
					}
				}
			}
			$out[] = array( 'id' => $aid, 's' => $existing ? ( has_post_thumbnail( $pid ) ? 'image-added' : 'no-image' ) : 'created' );
		} catch ( Exception $e ) {
			$out[] = array( 'id' => $aid, 's' => 'fail', 'e' => $e->getMessage() );
		}
	}
	wp_defer_term_counting( false );
	wp_send_json_success( $out );
} );

add_action( 'wp_ajax_prego_import_finish', function () {
	prego_admin_guard();
	$log   = array();
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
	if ( ! is_wp_error( $terms ) ) {
		wp_update_term_count_now( wp_list_pluck( $terms, 'term_taxonomy_id' ), 'product_cat' );
		$n = 0;
		foreach ( $terms as $t ) {
			if ( get_term_meta( $t->term_id, 'thumbnail_id', true ) ) { continue; }
			$q = get_posts( array( 'post_type' => 'product', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_thumbnail_id', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'terms' => $t->term_id, 'include_children' => true ) ) ) );
			if ( $q ) { update_term_meta( $t->term_id, 'thumbnail_id', get_post_thumbnail_id( $q[0] ) ); $n++; }
		}
		$log[] = $n . ' category images set';
	}
	if ( function_exists( 'wc_delete_product_transients' ) ) { wc_delete_product_transients(); }
	if ( function_exists( 'prego_build_menus' ) ) { prego_build_menus(); $log[] = 'menu rebuilt'; }
	wp_send_json_success( array( 'log' => $log, 'count' => (int) wp_count_posts( 'product' )->publish ) );
} );

/* ---------- Product photo galleries: every Alibaba photo, branded ---------- */
add_action( 'wp_ajax_prego_gallery_todo', function () {
	$p = prego_admin_guard();
	if ( isset( $p['mode'] ) && 'redo' === $p['mode'] ) { wp_send_json_success( array( 'items' => prego_gallery_redo_todo(), 'free' => '' ) ); }
	global $wpdb;
	$rows = $wpdb->get_results( "SELECT a.meta_value AS aid, u.meta_value AS url FROM {$wpdb->posts} p
		INNER JOIN {$wpdb->postmeta} a ON a.post_id = p.ID AND a.meta_key = '_alibaba_id'
		LEFT JOIN {$wpdb->postmeta} u ON u.post_id = p.ID AND u.meta_key = '_alibaba_url'
		LEFT JOIN {$wpdb->postmeta} g ON g.post_id = p.ID AND g.meta_key = '_prego_gallery_done'
		WHERE p.post_type = 'product' AND p.post_status = 'publish' AND g.meta_id IS NULL ORDER BY p.ID ASC" );
	$up = wp_upload_dir();
	$free = function_exists( 'disk_free_space' ) ? @disk_free_space( $up['basedir'] ) : false; // phpcs:ignore
	$items = array();
	foreach ( (array) $rows as $r ) { $items[] = array( 'aid' => $r->aid, 'u' => $r->url ); }
	wp_send_json_success( array( 'items' => $items, 'free' => $free ? size_format( $free ) : 'unknown' ) );
} );

/** Alibaba photo URLs only, without duplicates. */
function prego_gallery_clean_urls( $urls ) {
	return array_values( array_unique( array_filter( (array) $urls, function ( $u ) { return is_string( $u ) && preg_match( '#^https://[a-z0-9.-]*alicdn\.com/#i', $u ); } ) ) );
}

/** Adds Alibaba photos 2..n to the product gallery (photo 1 is already the main image). */
function prego_gallery_add( $aid, $urls ) {
	$pid = prego_find_by_alibaba_id( $aid );
	if ( ! $pid ) { return 'missing'; }
	if ( get_post_meta( $pid, '_prego_gallery_done', true ) !== '' ) { return 'skip'; }
	$product = wc_get_product( $pid );
	if ( ! $product ) { return 'missing'; }
	$urls = array_slice( prego_gallery_clean_urls( $urls ), 1, 12 );
	$ids = $product->get_gallery_image_ids();
	$up = wp_upload_dir();
	$ext = function_exists( 'imagewebp' ) ? 'webp' : 'jpg';
	$slug = get_post_field( 'post_name', $pid );
	$name = get_the_title( $pid );
	$failed = 0;
	foreach ( $urls as $u ) {
		$view = count( $ids ) + 2;
		$tmp = download_url( esc_url_raw( $u ), 45 );
		if ( is_wp_error( $tmp ) ) { $failed++; continue; }
		$dest = trailingslashit( $up['path'] ) . wp_unique_filename( $up['path'], $slug . '-' . $view . '-prego.' . $ext );
		$r = prego_bi_make( $tmp, $dest );
		@unlink( $tmp ); // phpcs:ignore
		if ( is_wp_error( $r ) ) { $failed++; continue; }
		$att = wp_insert_attachment( array( 'post_mime_type' => 'image/' . ( 'jpg' === $ext ? 'jpeg' : 'webp' ), 'post_title' => $name, 'post_status' => 'inherit' ), $dest, $pid );
		if ( is_wp_error( $att ) || ! $att ) { $failed++; continue; }
		wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $dest ) );
		update_post_meta( $att, '_wp_attachment_image_alt', sprintf( '%1$s – view %2$d – Prego Industries', $name, $view ) );
		update_post_meta( $att, '_prego_branded', 1 );
		update_post_meta( $att, '_prego_src_url', esc_url_raw( $u ) );
		$ids[] = (int) $att;
	}
	if ( $urls && $failed === count( $urls ) ) { return 'download-failed'; }
	$product->set_gallery_image_ids( $ids );
	$product->save();
	update_post_meta( $pid, '_prego_gallery_done', count( $ids ) );
	return count( $ids );
}

add_action( 'wp_ajax_prego_gallery_import', function () {
	$p = prego_admin_guard();
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	@set_time_limit( 300 ); // phpcs:ignore
	$out = array();
	foreach ( array_slice( isset( $p['items'] ) ? (array) $p['items'] : array(), 0, 3 ) as $it ) {
		$aid = isset( $it['aid'] ) ? preg_replace( '/\D/', '', (string) $it['aid'] ) : '';
		$imgs  = isset( $it['imgs'] ) ? $it['imgs'] : array();
		$out[] = array( 'aid' => $aid, 'r' => $aid ? ( empty( $p['redo'] ) ? prego_gallery_add( $aid, $imgs ) : prego_gallery_redo( $aid, $imgs ) ) : 'bad' );
	}
	wp_send_json_success( $out );
} );

/* ---------- Redo: rebuild gallery photos made before the white-background clean-up ---------- */

/** Products whose gallery still has photos without a remembered source URL (made before 3.9.1). */
function prego_gallery_redo_todo() {
	$items = array();
	$ids   = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_prego_gallery_done', 'orderby' => 'ID', 'order' => 'ASC' ) );
	foreach ( $ids as $pid ) {
		$gallery = array_filter( explode( ',', (string) get_post_meta( $pid, '_product_image_gallery', true ) ) );
		foreach ( $gallery as $att ) {
			if ( ! get_post_meta( (int) $att, '_prego_src_url', true ) ) {
				$items[] = array( 'aid' => get_post_meta( $pid, '_alibaba_id', true ), 'u' => get_post_meta( $pid, '_alibaba_url', true ) );
				break;
			}
		}
	}
	return $items;
}

/**
 * Rebuilds a product's older gallery photos from the Alibaba photos, in place:
 * same attachments and order, new branded files (white background), old files removed.
 */
function prego_gallery_redo( $aid, $urls ) {
	$pid     = prego_find_by_alibaba_id( $aid );
	$product = $pid ? wc_get_product( $pid ) : null;
	if ( ! $product ) { return 'missing'; }
	$urls = array_slice( prego_gallery_clean_urls( $urls ), 1, 12 );
	$done = 0;
	foreach ( array_values( $product->get_gallery_image_ids() ) as $j => $att ) {
		if ( get_post_meta( $att, '_prego_src_url', true ) || empty( $urls[ $j ] ) ) { continue; }
		$old = get_attached_file( $att );
		if ( ! $old ) { continue; }
		$tmp = download_url( esc_url_raw( $urls[ $j ] ), 45 );
		if ( is_wp_error( $tmp ) ) { continue; }
		$dir  = dirname( $old );
		$base = preg_replace( '/(-v\d+)?\.[a-z0-9]+$/i', '', basename( $old ) );
		$dest = trailingslashit( $dir ) . wp_unique_filename( $dir, $base . '-v2.' . pathinfo( $old, PATHINFO_EXTENSION ) );
		$r    = prego_bi_make( $tmp, $dest );
		@unlink( $tmp ); // phpcs:ignore
		if ( is_wp_error( $r ) ) { continue; }
		wp_delete_attachment_files( $att, wp_get_attachment_metadata( $att ), get_post_meta( $att, '_wp_attachment_backup_sizes', true ), $old );
		update_attached_file( $att, $dest );
		wp_update_attachment_metadata( $att, wp_generate_attachment_metadata( $att, $dest ) );
		update_post_meta( $att, '_prego_src_url', esc_url_raw( $urls[ $j ] ) );
		$done++;
	}
	return $done;
}
