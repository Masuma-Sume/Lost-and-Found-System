<?php
$title = 'Home - BRAC University Lost & Found';
ob_start();
?>

<div class="hero" style="background: linear-gradient(135deg, #009688, #004d40); color: white; padding: 3rem 0; margin: -2rem 0 2rem 0; text-align: center;">
    <div class="container">
        <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">
            <i class="fas fa-search"></i> Lost & Found
        </h1>
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">Find your lost items or help others find theirs</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="/report-lost" class="btn" style="background-color: #ff5722;">
                <i class="fas fa-exclamation-triangle"></i> Report Lost Item
            </a>
            <a href="/report-found" class="btn" style="background-color: #4caf50;">
                <i class="fas fa-hand-holding"></i> Report Found Item
            </a>
            <a href="/search" class="btn btn-secondary">
                <i class="fas fa-search"></i> Search Items
            </a>
        </div>
    </div>
</div>

<div class="grid" style="margin-bottom: 2rem;">
    <div class="card">
        <h3 style="color: #009688; margin-bottom: 1rem;">
            <i class="fas fa-exclamation-triangle"></i> Recent Lost Items
        </h3>
        <?php if (empty($recent_lost)): ?>
            <p style="color: #666; text-align: center; padding: 2rem;">No lost items found</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach (array_slice($recent_lost, 0, 5) as $item): ?>
                    <div style="border: 1px solid #eee; padding: 1rem; border-radius: 5px;">
                        <h4 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($item['Item_Name']); ?></h4>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($item['Location']); ?>
                        </p>
                        <p style="color: #666; font-size: 0.9rem;">
                            <i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($item['Date_Reported'])); ?>
                        </p>
                        <a href="/items/<?php echo $item['Item_ID']; ?>" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                            View Details
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 1rem;">
                <a href="/search?type=lost" class="btn btn-secondary">View All Lost Items</a>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="card">
        <h3 style="color: #009688; margin-bottom: 1rem;">
            <i class="fas fa-hand-holding"></i> Recent Found Items
        </h3>
        <?php if (empty($recent_found)): ?>
            <p style="color: #666; text-align: center; padding: 2rem;">No found items available</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php foreach (array_slice($recent_found, 0, 5) as $item): ?>
                    <div style="border: 1px solid #eee; padding: 1rem; border-radius: 5px;">
                        <h4 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($item['Item_Name']); ?></h4>
                        <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">
                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($item['Location']); ?>
                        </p>
                        <p style="color: #666; font-size: 0.9rem;">
                            <i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($item['Date_Reported'])); ?>
                        </p>
                        <a href="/items/<?php echo $item['Item_ID']; ?>" class="btn" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                            View Details
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 1rem;">
                <a href="/search?type=found" class="btn btn-secondary">View All Found Items</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($categories)): ?>
<div class="card">
    <h3 style="color: #009688; margin-bottom: 1rem;">
        <i class="fas fa-tags"></i> Popular Categories
    </h3>
    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
        <?php foreach ($categories as $category): ?>
            <a href="/search?category=<?php echo $category['Category_ID']; ?>" 
               class="btn btn-secondary" 
               style="padding: 0.5rem 1rem; font-size: 0.9rem; text-decoration: none;">
                <?php echo htmlspecialchars($category['Category_Name']); ?>
                <span style="background-color: rgba(255,255,255,0.2); padding: 0.2rem 0.5rem; border-radius: 10px; margin-left: 0.5rem;">
                    <?php echo $category['item_count']; ?>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';
?>
