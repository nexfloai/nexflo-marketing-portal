<?php
/**
 * Archive Template for Nexflo theme
 * 
 * @package Nexflo
 * @since 1.0
 */

get_header();
?>

<section class="hero">
    <div class="container">
        <div class="hero-content fade-in text-center">
            <h1>
                <?php 
                if (is_category()) {
                    echo 'Category: ' . single_cat_title('', false);
                } elseif (is_tag()) {
                    echo 'Tag: ' . single_tag_title('', false);
                } elseif (is_author()) {
                    echo 'Author: ' . get_the_author();
                } elseif (is_date()) {
                    echo 'Archives: ' . get_the_date('F Y');
                } else {
                    echo 'Blog Archives';
                }
                ?>
            </h1>
            <?php if (is_category() && category_description()): ?>
            <p class="lead"><?php echo category_description(); ?></p>
            <?php else: ?>
            <p class="lead">Insights on AI agent systems, contractor marketing, and business automation.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="container">
    <div class="section">
        <?php if (have_posts()): ?>
        
        <div class="content-grid">
            <?php while (have_posts()): the_post(); ?>
            
            <article class="content-card fade-in">
                <?php if (has_post_thumbnail()): ?>
                <div class="post-thumbnail">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                </div>
                <?php endif; ?>
                
                <div class="post-meta">
                    <span class="post-date"><?php echo get_the_date(); ?></span>
                    <?php if (has_category()): ?>
                    <span class="post-category">
                        <?php the_category(', '); ?>
                    </span>
                    <?php endif; ?>
                </div>
                
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                
                <div class="post-excerpt">
                    <?php 
                    if (has_excerpt()) {
                        the_excerpt();
                    } else {
                        echo wp_trim_words(get_the_content(), 25);
                    }
                    ?>
                </div>
                
                <a href="<?php the_permalink(); ?>" class="btn btn-secondary">Read More</a>
            </article>
            
            <?php endwhile; ?>
        </div>
        
        <!-- Pagination -->
        <?php
        $pagination = paginate_links(array(
            'prev_text' => '← Previous',
            'next_text' => 'Next →',
            'type' => 'array'
        ));
        
        if ($pagination): ?>
        <nav class="pagination-nav mt-4" aria-label="Posts pagination">
            <ul class="pagination">
                <?php foreach ($pagination as $link): ?>
                <li><?php echo $link; ?></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <?php endif; ?>
        
        <?php else: ?>
        
        <div class="content-card text-center">
            <h2>No posts found</h2>
            <p>Sorry, there are no posts matching your criteria.</p>
            <a href="<?php echo home_url('/'); ?>" class="btn btn-primary">Return to Homepage</a>
        </div>
        
        <?php endif; ?>
    </div>
</div>

<style>
.post-meta {
    color: #656d76;
    font-size: 14px;
    margin-bottom: 16px;
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.post-meta a {
    color: inherit;
    text-decoration: none;
}

.post-meta a:hover {
    color: #24292f;
    text-decoration: underline;
}

.post-thumbnail {
    margin-bottom: 16px;
    border-radius: 8px;
    overflow: hidden;
}

.post-thumbnail img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.3s;
}

.post-thumbnail:hover img {
    transform: scale(1.02);
}

.content-card h2 {
    margin-bottom: 16px;
    border-bottom: none;
    padding-bottom: 0;
}

.content-card h2 a {
    color: #24292f;
    text-decoration: none;
}

.content-card h2 a:hover {
    color: #0969da;
    text-decoration: underline;
}

.post-excerpt {
    margin-bottom: 20px;
    line-height: 1.6;
}

.pagination-nav {
    text-align: center;
}

.pagination {
    display: inline-flex;
    list-style: none;
    gap: 8px;
    padding: 0;
    margin: 0;
}

.pagination li {
    margin: 0;
}

.pagination a,
.pagination span {
    display: block;
    padding: 8px 12px;
    border: 1px solid #d0d7de;
    border-radius: 6px;
    text-decoration: none;
    color: #24292f;
    transition: all 0.2s;
}

.pagination a:hover {
    background-color: #f6f8fa;
    text-decoration: none;
}

.pagination .current {
    background-color: #2da44e;
    color: #ffffff;
    border-color: #2da44e;
}

.pagination .dots {
    border: none;
    background: none;
    color: #656d76;
}

@media (max-width: 768px) {
    .post-meta {
        flex-direction: column;
        gap: 8px;
    }
    
    .content-grid {
        grid-template-columns: 1fr;
    }
    
    .pagination {
        flex-wrap: wrap;
        justify-content: center;
    }
}
</style>

<?php get_footer(); ?>
