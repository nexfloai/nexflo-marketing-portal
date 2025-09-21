<?php
/**
 * Performance Dashboard Template Part
 * 
 * @package Nexflo
 * @since 1.0
 */

$metrics = nexflo_get_performance_metrics();
?>

<div class="performance-dashboard fade-in">
    <div class="performance-grid">
        <?php foreach ($metrics as $key => $metric): ?>
        <div class="performance-metric slide-up">
            <div class="metric-value"><?php echo esc_html($metric['value']); ?></div>
            <div class="metric-label"><?php echo esc_html($metric['label']); ?></div>
            <div class="metric-description"><?php echo esc_html($metric['description']); ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="terminal mt-4 fade-in">
    <div class="terminal-header">
        <div class="terminal-controls">
            <span class="terminal-btn close"></span>
            <span class="terminal-btn minimize"></span>
            <span class="terminal-btn maximize"></span>
        </div>
        <div class="terminal-title">performance@stats</div>
    </div>
    <div class="terminal-content">
        <div class="terminal-line">
            <span class="terminal-prompt">nexflo@terminal:~$</span>
            <span class="terminal-command">stats --detailed</span>
        </div>
        <div class="terminal-output">
            > Ad Spend ↓ 40–50% (target with data agents)<br>
            > Installs/Month: 115–165 (projection by market)<br>
            > Net Margin: ~40% (vs ~30% baseline)<br>
            > Close Rate: 61%+ (track record)<br>
            > Retention: 82% (track record)<br>
            > Speed-to-Lead: &lt;60s (SLA)<br>
            > No-Show Reduction: 20–35% (with automation)<br>
            > D2D Throughput: 12 reps × 50–70 doors/day
        </div>
        <div class="terminal-line">
            <span class="terminal-prompt">nexflo@terminal:~$</span>
            <span class="terminal-command">impact --summary</span>
        </div>
        <div class="terminal-output">
            > Replace headcount with agent systems<br>
            > Scale installs without scaling payroll<br>
            > Perfect for contractors ($500K–$7.5M revenue)
        </div>
    </div>
</div>
