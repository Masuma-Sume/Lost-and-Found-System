<?php
require_once 'config.php';
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$suggestions = [];
$input_text = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $input_text = trim($_POST['input_text'] ?? '');
    
    if (!empty($input_text)) {
        $suggestions = generateAISuggestions($input_text);
    }
}

function generateAISuggestions($input) {
    $suggestions = [];
    $input_lower = strtolower($input);
    
    // Smart category detection
    $category_suggestions = detectCategory($input_lower);
    if ($category_suggestions) {
        $suggestions['category'] = $category_suggestions;
    }
    
    // Smart description enhancement
    $description_suggestions = enhanceDescription($input_lower);
    if ($description_suggestions) {
        $suggestions['description'] = $description_suggestions;
    }
    
    // Smart location suggestions
    $location_suggestions = suggestLocation($input_lower);
    if ($location_suggestions) {
        $suggestions['location'] = $location_suggestions;
    }
    
    // Smart search suggestions
    $search_suggestions = generateSearchTerms($input_lower);
    if ($search_suggestions) {
        $suggestions['search'] = $search_suggestions;
    }
    
    return $suggestions;
}

function detectCategory($input) {
    // Get real category data from database
    global $conn;
    
    try {
        $categories_sql = "SELECT Category_ID, Category_Name FROM categories ORDER BY Category_Name ASC";
        $stmt = executeQuery($conn, $categories_sql, [], '');
        $db_categories = fetchAll($stmt);
        
        // Get category usage statistics
        $category_stats_sql = "SELECT c.Category_Name, COUNT(i.Item_ID) as item_count
                              FROM categories c
                              LEFT JOIN items i ON c.Category_ID = i.Category_ID
                              GROUP BY c.Category_ID, c.Category_Name
                              ORDER BY item_count DESC";
        $stmt = executeQuery($conn, $category_stats_sql, [], '');
        $category_stats = fetchAll($stmt);
        
    } catch (Exception $e) {
        $db_categories = [];
        $category_stats = [];
    }
    
    $category_keywords = [
        'Electronics' => [
            'phone', 'laptop', 'computer', 'charger', 'headphone', 'earphone', 'tablet', 'ipad', 
            'macbook', 'keyboard', 'mouse', 'cable', 'wire', 'battery', 'power', 'electronic', 
            'device', 'gadget', 'camera', 'watch', 'smartwatch', 'usb', 'power bank', 'speaker'
        ],
        'Books' => [
            'book', 'textbook', 'notebook', 'diary', 'journal', 'magazine', 'novel', 'dictionary', 
            'manual', 'guide', 'paper', 'document', 'folder', 'binder', 'notepad', 'sketchbook'
        ],
        'Accessories' => [
            'bag', 'backpack', 'wallet', 'purse', 'watch', 'bracelet', 'necklace', 'ring', 
            'earring', 'sunglasses', 'glasses', 'belt', 'scarf', 'hat', 'cap', 'umbrella', 
            'key', 'keychain', 'lanyard', 'phone case', 'laptop bag'
        ],
        'Documents' => [
            'id', 'card', 'license', 'passport', 'certificate', 'degree', 'transcript', 'receipt', 
            'ticket', 'voucher', 'coupon', 'letter', 'envelope', 'stamp', 'visa', 'permit'
        ],
        'Clothing' => [
            'shirt', 'pant', 'dress', 'jacket', 'coat', 'sweater', 'hoodie', 't-shirt', 'jeans', 
            'skirt', 'sock', 'shoe', 'boot', 'sneaker', 'sandal', 'tie', 'scarf', 'glove', 'mitten',
            'blouse', 'trouser', 'shorts', 'sweatshirt'
        ],
        'Jewelry' => [
            'ring', 'necklace', 'bracelet', 'earring', 'chain', 'pendant', 'brooch', 'pin',
            'watch', 'bangle', 'anklet', 'cufflink'
        ],
        'Sports Equipment' => [
            'ball', 'racket', 'bat', 'helmet', 'glove', 'shoe', 'sneaker', 'jersey', 'uniform',
            'gym', 'fitness', 'yoga', 'mat', 'dumbbell', 'water bottle'
        ],
        'Stationery' => [
            'pen', 'pencil', 'marker', 'highlighter', 'eraser', 'ruler', 'calculator', 'compass',
            'protractor', 'stapler', 'staples', 'clip', 'binder', 'folder', 'notebook'
        ]
    ];
    
    $scores = [];
    foreach ($category_keywords as $category => $keywords) {
        $score = 0;
        foreach ($keywords as $keyword) {
            if (strpos($input, $keyword) !== false) {
                $score++;
            }
        }
        $scores[$category] = $score;
    }
    
    // Add bonus points for popular categories
    foreach ($category_stats as $stat) {
        $category = $stat['Category_Name'];
        if (isset($scores[$category])) {
            $scores[$category] += ($stat['item_count'] / 20); // Bonus based on usage
        }
    }
    
    $max_score = max($scores);
    if ($max_score > 0) {
        $best_category = array_search($max_score, $scores);
        
        // Get usage stats for the suggested category
        $category_usage = 0;
        foreach ($category_stats as $stat) {
            if ($stat['Category_Name'] === $best_category) {
                $category_usage = $stat['item_count'];
                break;
            }
        }
        
        return [
            'suggested' => $best_category,
            'confidence' => min(100, ($max_score / 3) * 100),
            'alternatives' => array_slice(array_keys(array_filter($scores, function($s) { return $s > 0; })), 0, 3),
            'usage_stats' => $category_stats,
            'category_usage' => $category_usage
        ];
    }
    
    return [
        'suggested' => null,
        'confidence' => 0,
        'alternatives' => [],
        'usage_stats' => $category_stats,
        'category_usage' => 0
    ];
}

function enhanceDescription($input) {
    $enhancements = [];
    
    // Add descriptive words based on input
    if (strpos($input, 'phone') !== false) {
        $enhancements[] = "Include brand, model, color, and any distinguishing features like case or screen protector";
    }
    
    if (strpos($input, 'laptop') !== false) {
        $enhancements[] = "Mention brand, screen size, color, and any stickers or damage";
    }
    
    if (strpos($input, 'book') !== false) {
        $enhancements[] = "Include title, author, edition, and any notes or bookmarks";
    }
    
    if (strpos($input, 'wallet') !== false) {
        $enhancements[] = "Describe color, material, brand, and any contents like cards or cash";
    }
    
    if (strpos($input, 'key') !== false) {
        $enhancements[] = "Mention what the key is for (car, house, office) and any keychain";
    }
    
    if (strpos($input, 'glasses') !== false) {
        $enhancements[] = "Include frame color, lens type (prescription/sunglasses), and any case";
    }
    
    // General suggestions
    $enhancements[] = "Add specific details like brand, color, size, or unique markings";
    $enhancements[] = "Include the exact location where it was lost/found";
    $enhancements[] = "Mention any distinguishing features or damage";
    
    return array_unique($enhancements);
}

function suggestLocation($input) {
    // Get real hotspot data from database
    global $conn;
    
    try {
        $hotspots_sql = "SELECT 
                            Location,
                            COUNT(*) as total_items,
                            SUM(CASE WHEN Item_Type = 'lost' THEN 1 ELSE 0 END) as lost_items,
                            SUM(CASE WHEN Item_Type = 'found' THEN 1 ELSE 0 END) as found_items
                         FROM items 
                         GROUP BY Location 
                         ORDER BY total_items DESC 
                         LIMIT 10";
        
        $stmt = executeQuery($conn, $hotspots_sql, [], '');
        $hotspots_data = fetchAll($stmt);
        
        // Enhanced location matching with real data
        $location_keywords = [
            'Main Campus Library' => ['library', 'study', 'quiet', 'book', 'reading', 'textbook', 'research'],
            'Academic Building A' => ['classroom', 'lecture', 'professor', 'class', 'course', 'academic', 'education'],
            'Academic Building B' => ['lab', 'laboratory', 'computer', 'science', 'experiment', 'research', 'practical'],
            'Cafeteria' => ['food', 'eat', 'lunch', 'dinner', 'cafeteria', 'dining', 'meal', 'snack'],
            'Student Center' => ['student', 'center', 'lounge', 'meeting', 'group', 'social', 'activity'],
            'Sports Complex' => ['gym', 'sport', 'fitness', 'exercise', 'workout', 'basketball', 'athletic', 'physical'],
            'Parking Lot' => ['car', 'parking', 'vehicle', 'drive', 'motorcycle', 'transport', 'garage'],
            'Computer Lab' => ['computer', 'lab', 'programming', 'coding', 'software', 'digital', 'tech'],
            'Auditorium' => ['auditorium', 'event', 'presentation', 'conference', 'meeting', 'stage', 'performance'],
            'Garden Area' => ['garden', 'outdoor', 'fresh', 'nature', 'walk', 'green', 'peaceful']
        ];
        
        $scores = [];
        foreach ($location_keywords as $location => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                if (strpos($input, $keyword) !== false) {
                    $score++;
                }
            }
            $scores[$location] = $score;
        }
        
        // Add bonus points for locations with high activity
        foreach ($hotspots_data as $hotspot) {
            $location = $hotspot['Location'];
            if (isset($scores[$location])) {
                $scores[$location] += ($hotspot['total_items'] / 10); // Bonus based on activity
            }
        }
        
        $max_score = max($scores);
        if ($max_score > 0) {
            $suggested_location = array_search($max_score, $scores);
            
            // Get hotspot data for the suggested location
            $hotspot_info = null;
            foreach ($hotspots_data as $hotspot) {
                if ($hotspot['Location'] === $suggested_location) {
                    $hotspot_info = $hotspot;
                    break;
                }
            }
            
            return [
                'suggested' => $suggested_location,
                'hotspot_data' => $hotspot_info,
                'alternatives' => array_slice(array_keys(array_filter($scores, function($s) { return $s > 0; })), 0, 3),
                'all_hotspots' => $hotspots_data
            ];
        }
        
        return [
            'suggested' => null,
            'hotspot_data' => null,
            'alternatives' => [],
            'all_hotspots' => $hotspots_data
        ];
        
    } catch (Exception $e) {
        // Fallback to static locations if database fails
        $locations = [
            'Main Campus Library' => ['library', 'study', 'quiet', 'book', 'reading'],
            'Academic Building A' => ['classroom', 'lecture', 'professor', 'class', 'course'],
            'Academic Building B' => ['lab', 'laboratory', 'computer', 'science', 'experiment'],
            'Cafeteria' => ['food', 'eat', 'lunch', 'dinner', 'cafeteria', 'dining'],
            'Student Center' => ['student', 'center', 'lounge', 'meeting', 'group'],
            'Sports Complex' => ['gym', 'sport', 'fitness', 'exercise', 'workout', 'basketball'],
            'Parking Lot' => ['car', 'parking', 'vehicle', 'drive', 'motorcycle'],
            'Computer Lab' => ['computer', 'lab', 'programming', 'coding', 'software'],
            'Auditorium' => ['auditorium', 'event', 'presentation', 'conference', 'meeting'],
            'Garden Area' => ['garden', 'outdoor', 'fresh', 'nature', 'walk']
        ];
        
        $scores = [];
        foreach ($locations as $location => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                if (strpos($input, $keyword) !== false) {
                    $score++;
                }
            }
            $scores[$location] = $score;
        }
        
        $max_score = max($scores);
        if ($max_score > 0) {
            $suggested_location = array_search($max_score, $scores);
            return [
                'suggested' => $suggested_location,
                'hotspot_data' => null,
                'alternatives' => array_slice(array_keys(array_filter($scores, function($s) { return $s > 0; })), 0, 3),
                'all_hotspots' => []
            ];
        }
        
        return null;
    }
}

function generateSearchTerms($input) {
    $search_terms = [];
    
    // Generate related search terms
    $synonyms = [
        'phone' => ['mobile', 'cellphone', 'smartphone', 'device'],
        'laptop' => ['computer', 'notebook', 'macbook', 'pc'],
        'wallet' => ['purse', 'billfold', 'money holder'],
        'key' => ['keys', 'keychain', 'keyring'],
        'book' => ['textbook', 'novel', 'manual', 'guide'],
        'glasses' => ['spectacles', 'eyeglasses', 'sunglasses'],
        'bag' => ['backpack', 'purse', 'handbag', 'tote'],
        'watch' => ['timepiece', 'wristwatch', 'clock']
    ];
    
    foreach ($synonyms as $word => $synonym_list) {
        if (strpos($input, $word) !== false) {
            $search_terms = array_merge($search_terms, $synonym_list);
        }
    }
    
    // Add common search variations
    $search_terms[] = $input . ' lost';
    $search_terms[] = $input . ' found';
    $search_terms[] = 'missing ' . $input;
    $search_terms[] = 'lost ' . $input;
    
    return array_unique(array_slice($search_terms, 0, 5));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple AI Assistant - BRAC University</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary-color: #009688;
            --secondary-color: #ffffff;
            --text-color: #222;
            --text-light: #666;
            --border-color: #e0e0e0;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --shadow: 0 2px 15px rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 0;
            margin: 0;
        }

        .top-bar {
            background: var(--primary-color);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-menu {
            display: flex;
            gap: 1rem;
        }

        .nav-item {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.1);
            transition: left 0.3s ease;
        }

        .nav-item:hover::before {
            left: 0;
        }

        .nav-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: var(--primary-color);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .ai-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }

        .input-group {
            margin-bottom: 2rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-color);
        }

        .input-group input {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(0, 150, 136, 0.1);
        }

        .btn {
            background: var(--primary-color);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn:hover {
            background: #00796B;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 150, 136, 0.3);
        }

        .suggestions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .suggestion-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1.5rem;
            border-left: 4px solid var(--primary-color);
        }

        .suggestion-card h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .suggestion-list {
            list-style: none;
        }

        .suggestion-list li {
            background: white;
            padding: 0.8rem;
            margin: 0.5rem 0;
            border-radius: 5px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .suggestion-list li:hover {
            background: #e3f2fd;
            border-color: var(--info-color);
        }

        .hotspot-stats {
            font-size: 0.8rem;
            color: var(--text-light);
            font-weight: normal;
        }

        .hotspot-list {
            margin-top: 0.5rem;
        }

        .hotspot-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem;
            margin: 0.3rem 0;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 3px solid var(--primary-color);
        }

        .hotspot-name {
            font-weight: 600;
            color: var(--text-color);
        }

        .hotspot-count {
            background: var(--primary-color);
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .confidence {
            background: var(--success-color);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .no-suggestions {
            text-align: center;
            color: var(--text-light);
            padding: 3rem;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .examples {
            background: #e3f2fd;
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1rem;
        }

        .examples h4 {
            color: var(--info-color);
            margin-bottom: 0.5rem;
        }

        .examples p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .suggestions {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 2rem;
            }

            .top-bar {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .nav-menu {
                flex-wrap: wrap;
                justify-content: center;
                gap: 0.5rem;
            }

            .nav-item {
                font-size: 0.9rem;
                padding: 0.4rem 0.8rem;
            }

            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <div class="logo">
            <i class="fas fa-robot"></i> BRAC UNIVERSITY LOST & FOUND
        </div>
        <div class="nav-menu">
            <a href="home.php" class="nav-item">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="search.php" class="nav-item">
                <i class="fas fa-search"></i> Search
            </a>
            <a href="advanced_search.php" class="nav-item">
                <i class="fas fa-search-plus"></i> Advanced Search
            </a>
            <a href="hotspots.php" class="nav-item">
                <i class="fas fa-fire"></i> Hotspots
            </a>
            <a href="profile.php" class="nav-item">
                <i class="fas fa-user"></i> Profile
            </a>
            <a href="logout.php" class="nav-item">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <div class="container">
        <div class="header">
            <h1><i class="fas fa-robot"></i> Simple AI Assistant</h1>
            <p>Get smart suggestions for your lost and found items</p>
        </div>

        <div class="ai-section">
            <form method="POST">
                <div class="input-group">
                    <label for="input_text">Describe your item or what you're looking for:</label>
                    <input type="text" 
                           id="input_text" 
                           name="input_text" 
                           placeholder="e.g., iPhone 13 Pro, MacBook Air, textbook, wallet, keys..."
                           value="<?php echo htmlspecialchars($input_text); ?>"
                           required>
                </div>
                
                <button type="submit" class="btn">
                    <i class="fas fa-magic"></i> Get AI Suggestions
                </button>
            </form>

            <div class="examples">
                <h4><i class="fas fa-lightbulb"></i> Try these examples:</h4>
                <p>• "iPhone 13 Pro with cracked screen" • "MacBook Air silver laptop" • "Calculus textbook" • "Black leather wallet" • "Car keys with Toyota keychain"</p>
            </div>

            <?php if (!empty($suggestions)): ?>
                <div class="suggestions">
                    <?php if (isset($suggestions['category'])): ?>
                        <div class="suggestion-card">
                            <h3>
                                <i class="fas fa-tag"></i> Category Suggestion
                                <span class="confidence"><?php echo round($suggestions['category']['confidence']); ?>%</span>
                            </h3>
                            <ul class="suggestion-list">
                                <?php if ($suggestions['category']['suggested']): ?>
                                    <li>
                                        <strong>Suggested:</strong> <?php echo htmlspecialchars($suggestions['category']['suggested']); ?>
                                        <?php if ($suggestions['category']['category_usage'] > 0): ?>
                                            <span class="hotspot-stats">
                                                (<?php echo $suggestions['category']['category_usage']; ?> items in this category)
                                            </span>
                                        <?php endif; ?>
                                    </li>
                                <?php endif; ?>
                                
                                <?php if (!empty($suggestions['category']['alternatives'])): ?>
                                    <li><strong>Alternatives:</strong> <?php echo implode(', ', $suggestions['category']['alternatives']); ?></li>
                                <?php endif; ?>
                                
                                <?php if (!empty($suggestions['category']['usage_stats'])): ?>
                                    <li>
                                        <strong>Popular Categories:</strong>
                                        <div class="hotspot-list">
                                            <?php foreach (array_slice($suggestions['category']['usage_stats'], 0, 5) as $stat): ?>
                                                <div class="hotspot-item">
                                                    <span class="hotspot-name"><?php echo htmlspecialchars($stat['Category_Name']); ?></span>
                                                    <span class="hotspot-count"><?php echo $stat['item_count']; ?> items</span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($suggestions['description'])): ?>
                        <div class="suggestion-card">
                            <h3><i class="fas fa-edit"></i> Description Tips</h3>
                            <ul class="suggestion-list">
                                <?php foreach ($suggestions['description'] as $tip): ?>
                                    <li><?php echo htmlspecialchars($tip); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($suggestions['location'])): ?>
                        <div class="suggestion-card">
                            <h3><i class="fas fa-map-marker-alt"></i> Location Suggestions</h3>
                            <ul class="suggestion-list">
                                <?php if ($suggestions['location']['suggested']): ?>
                                    <li>
                                        <strong>Suggested:</strong> <?php echo htmlspecialchars($suggestions['location']['suggested']); ?>
                                        <?php if ($suggestions['location']['hotspot_data']): ?>
                                            <span class="hotspot-stats">
                                                (<?php echo $suggestions['location']['hotspot_data']['total_items']; ?> items, 
                                                <?php echo $suggestions['location']['hotspot_data']['lost_items']; ?> lost, 
                                                <?php echo $suggestions['location']['hotspot_data']['found_items']; ?> found)
                                            </span>
                                        <?php endif; ?>
                                    </li>
                                <?php endif; ?>
                                
                                <?php if (!empty($suggestions['location']['alternatives'])): ?>
                                    <li><strong>Alternatives:</strong> <?php echo implode(', ', $suggestions['location']['alternatives']); ?></li>
                                <?php endif; ?>
                                
                                <?php if (!empty($suggestions['location']['all_hotspots'])): ?>
                                    <li>
                                        <strong>Top Active Locations:</strong>
                                        <div class="hotspot-list">
                                            <?php foreach (array_slice($suggestions['location']['all_hotspots'], 0, 5) as $hotspot): ?>
                                                <div class="hotspot-item">
                                                    <span class="hotspot-name"><?php echo htmlspecialchars($hotspot['Location']); ?></span>
                                                    <span class="hotspot-count"><?php echo $hotspot['total_items']; ?> items</span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($suggestions['search'])): ?>
                        <div class="suggestion-card">
                            <h3><i class="fas fa-search"></i> Search Terms</h3>
                            <ul class="suggestion-list">
                                <?php foreach ($suggestions['search'] as $term): ?>
                                    <li><?php echo htmlspecialchars($term); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                <div class="no-suggestions">
                    <i class="fas fa-search" style="font-size: 3rem; color: var(--text-light); margin-bottom: 1rem;"></i>
                    <p>No specific suggestions found for your input.</p>
                    <p>Try being more specific or use different keywords.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="ai-section">
            <h2><i class="fas fa-info-circle"></i> How It Works</h2>
            <p>This simple AI assistant uses pattern recognition and keyword matching to provide smart suggestions for:</p>
            <ul style="margin: 1rem 0; padding-left: 2rem;">
                <li><strong>Category Detection:</strong> Automatically suggests the best category for your item</li>
                <li><strong>Description Enhancement:</strong> Provides tips to make your description more detailed</li>
                <li><strong>Location Suggestions:</strong> Recommends likely locations based on item type</li>
                <li><strong>Search Terms:</strong> Generates related keywords to help others find your item</li>
            </ul>
        </div>
    </div>
</body>
</html>
