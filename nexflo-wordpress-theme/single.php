<?php
/**
 * Single Post Template for Nexflo theme
 * 
 * @package Nexflo
 * @since 1.0
 */

get_header();
?>

<div class="container">
    <div class="section">
        <?php while (have_posts()): the_post(); ?>
        
        <article class="content-card fade-in">
            <header class="post-header">
                <h1><?php the_title(); ?></h1>
                <div class="post-meta">
                    <span class="post-date"><?php echo get_the_date(); ?></span>
                    <span class="post-author">by <?php the_author(); ?></span>
                    <?php if (has_category()): ?>
                    <span class="post-category">
                        in <?php the_category(', '); ?>
                    </span>
                    <?php endif; ?>
                </div>
                
                <?php if (has_post_thumbnail()): ?>
                <div class="post-thumbnail">
                    <?php the_post_thumbnail('large'); ?>
                </div>
                <?php endif; ?>
            </header>
            
            <div class="post-content">
                <?php the_content(); ?>
            </div>
            
            <?php if (has_tag()): ?>
            <footer class="post-footer">
                <div class="post-tags">
                    <strong>Tags:</strong> <?php the_tags('', ', ', ''); ?>
                </div>
            </footer>
            <?php endif; ?>
        </article>
        
        <!-- Related Posts -->
        <?php
        $related_posts = get_posts(array(
            'category__in' => wp_get_post_categories(get_the_ID()),
            'numberposts' => 3,
            'post__not_in' => array(get_the_ID())
        ));
        
        if ($related_posts): ?>
        <section class="related-posts mt-4">
            <h3>Related Articles</h3>
            <div class="content-grid">
                <?php foreach ($related_posts as $post): setup_postdata($post); ?>
                <div class="content-card fade-in">
                    <?php if (has_post_thumbnail()): ?>
                    <div class="post-thumbnail">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                    <a href="<?php the_permalink(); ?>" class="btn btn-secondary">Read More</a>
                </div>
                <?php endforeach; wp_reset_postdata(); ?>
            </div>
        </section>
        <?php endif; ?>
        
        <?php endwhile; ?>
    </div>
</div>

<style>
.post-header {
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 1px solid #d0d7de;
}

.post-meta {
    color: #656d76;
    font-size: 14px;
    margin-top: 16px;
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.post-meta span {
    display: flex;
    align-items: center;
}

.post-thumbnail {
    margin: 24px 0;
    border-radius: 8px;
    overflow: hidden;
}

.post-thumbnail img {
    width: 100%;
    height: auto;
    display: block;
}

.post-content {
    line-height: 1.7;
    font-size: 16px;
}

.post-content h2,
.post-content h3,
.post-content h4 {
    margin-top: 32px;
    margin-bottom: 16px;
}

.post-content p {
    margin-bottom: 20px;
}

.post-content ul,
.post-content ol {
    margin-bottom: 20px;
    padding-left: 24px;
}

.post-content li {
    margin-bottom: 8px;
}

.post-content blockquote {
    margin: 24px 0;
    padding: 16px 24px;
    background-color: #f6f8fa;
    border-left: 4px solid #2da44e;
    font-style: italic;
}

.post-content code {
    background-color: #f6f8fa;
    padding: 2px 6px;
    border-radius: 3px;
    font-family: 'SF Mono', Monaco, 'Cascadia Code', 'Roboto Mono', Consolas, 'Courier New', monospace;
    font-size: 14px;
}

.post-content pre {
    background-color: #24292f;
    color: #e6edf3;
    padding: 16px;
    border-radius: 6px;
    overflow-x: auto;
    margin: 24px 0;
}

.post-content pre code {
    background: none;
    padding: 0;
    color: inherit;
}

.post-footer {
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid #d0d7de;
}

.post-tags {
    font-size: 14px;
    color: #656d76;
}

.post-tags a {
    color: #0969da;
    text-decoration: none;
}

.post-tags a:hover {
    text-decoration: underline;
}

.related-posts {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 2px solid #d0d7de;
}

.related-posts h3 {
    margin-bottom: 32px;
    text-align: center;
}

@media (max-width: 768px) {
    .post-meta {
        flex-direction: column;
        gap: 8px;
    }
    
    .post-content {
        font-size: 15px;
    }
    
    .related-posts .content-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php get_footer(); ?>
