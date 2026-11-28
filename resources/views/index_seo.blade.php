
<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset
    xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
    xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
    xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">

    <url>
        <loc>{{asset('/')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('ourproduct')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('all_projects')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('all_blog')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('about')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('bio')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('factory')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('portfolio')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('story')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>
    <url>
        <loc>{{route('contact_us')}}</loc>
        <lastmod>2022-08-04T11:57:22+00:00</lastmod>
        <priority>1.00</priority>
    </url>



    @foreach($categories as $category)
        <url>
            <loc>{{route('products',[$category['id'],\Illuminate\Support\Str::slug($category['name'])])}}</loc>
            <lastmod>2022-08-04T11:57:22+00:00</lastmod>
            <priority>1.00</priority>
        </url>
    @endforeach
    @foreach($producrs as $product)
        <url>
            <loc>{{route('show_products',[$product['id'],\Illuminate\Support\Str::slug($product['title'])])}}</loc>
            <lastmod>2022-08-04T11:57:22+00:00</lastmod>
            <priority>1.00</priority>
        </url>
    @endforeach
    @foreach($blogs as $blog)
        <url>
            <loc>{{route('show_blog',[$blog['id'],\Illuminate\Support\Str::slug($blog['title'])])}}</loc>
            <lastmod>2022-08-04T11:57:22+00:00</lastmod>
            <priority>1.00</priority>
        </url>
    @endforeach





</urlset>
