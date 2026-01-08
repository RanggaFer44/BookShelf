<?php
// Database configuration - MUST BE AT THE VERY TOP, BEFORE ANY OUTPUT
require_once '../config.php'; // Adjust path as needed

// Debug: Check if config is loaded
if (!defined('SUPABASE_URL')) {
    die('Config file not loaded properly. Check the path to config.php');
}

// Function to fetch books from Supabase
function fetchNewBooksFromSupabase($timeRange = '-2 months'){
    // Calculate date 2 months ago
    $twoMonthsAgo = date('Y-m-d', strtotime($timeRange));
    
    // Supabase URL with date filter
    $url = SUPABASE_URL . '/rest/v1/books?select=id,title,author,genre,image_url,created_at,release_date,rating&created_at=gte.' . $twoMonthsAgo . '&order=created_at.desc';
    
    // Set up cURL request
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Content-Type: ' . 'application/json'
    ]);
    
    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        error_log('Supabase connection error: ' . curl_error($ch));
        curl_close($ch);
        return [];
    }
    
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        $error_msg = 'HTTP Error: ' . $httpCode;
        error_log($error_msg);
        return ['error' => $error_msg, 'http_code' => $httpCode];
    }
    
    $books = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error_msg = 'JSON Error' . json_last_error_msg();
        error_log('JSON parsing error from Supabase');
        return ['error' => $error_msg];
    }
    
    return [
        'books' => $books,
        'filter_date' => $twoMonthsAgo,
        'time_range' => $timeRange
    ];
}

function groupByGenre($books) {
    $groupedBooks = [];
    if (!is_array($books)) {
        return $groupedBooks;
    }

    foreach ($books as $book) {
        $genre = $book['genre'] ?? 'Uncategorized';
        $genre = trim($genre);
        if (empty($genre)) {
            $genre = 'Uncategorized';
        }

        if (!isset($groupedBooks[$genre])) {
            $groupedBooks[$genre] = [];
        }

        $groupedBooks[$genre][] = $book;
    }

    ksort($groupedBooks);
    return $groupedBooks;
}

// Test connection first
$connectionTest = testSupabaseConnection();

$thisWeekresult = fetchNewBooksFromSupabase('-1 week');
if (isset($thisWeekresult['error'])) {
    $thisWeekBooks = [];
    $thisWeekError = $thisWeekresult['error'];
} else {
    $thisWeekBooks = $thisWeekresult['books'];
    $thisWeekFilterDate = $thisWeekresult['filter_date'];
}

$twoMonthsResult = fetchNewBooksFromSupabase('-2 months');
if (isset($twoMonthsResult['error'])) {
    $twoMonthsBooks = [];
    $twoMonthsError = $twoMonthsResult['error'];
} else {
    $twoMonthsBooks = $twoMonthsResult['books'];
    $twomonthsFilterDate = $twoMonthsResult['filter_date'];
}

$groupedBooks = groupByGenre($twoMonthsBooks);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookShelf</title>
    <link rel="stylesheet" href="styling/main.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <!-- Debug Information (remove in production) -->
    <div class="debug-info">
        <strong>New Releases</strong><br>
        This Week: <?php echo count($thisWeekBooks); ?> books<br>
        Last 2 Months: <?php echo count($twoMonthsBooks); ?> books<br>
        Genres: <?php echo count($groupedBooks); ?>
    </div>

    <!-- Header/Navbar -->
    <header id="navigate" style="position: fixed; top: 0; left: 0; right: 0; z-index: 1000;">
        <a href="/#">
            <h2>BookShelf</h2>
        </a>
        <span class="navMenu">
            <a href="./main.php">Home</a>
            <a href="./newRelease.php">New Comers</a>
            <a href="/#">My Collection</a>
        </span>
        <div id="dropdown">
            <button id="profile-btn" style="background: none; border: none;">
                <img src="icon/deafultProf.png" alt="Profile" style="
                        width: 50px;
                        height: 50px;
                        cursor: pointer;
                        border-radius: 50%;
                        border: 2px solid #007bff;
                    " onerror="this.src='https://ui-avatars.com/api/?name=User&background=007bff&color=fff&size=50'">
            </button>
            <div id="dropdownMenu" class="dropdownMenu" style="display: none;">
                <button class="dropdown-btn" onclick="window.location.href='./login.php'">Log In</button>
                <button class="dropdown-btn" onclick="window.location.href='./signUp.php'">Sign Up</button>
            </div>
        </div>
    </header>

    <div id="shelf">
        <!-- SECTION 1: This Week's New Books -->
        <div class="this-week-section">
            <div class="section-header">
                <h2 class="shelf-title">
                    🔥 This Week's New Arrivals
                    <?php if (isset($thisWeekFilterDate)): ?>
                    <small class="text-muted" style="font-size: 1rem;">
                        (since <?php echo date('M d', strtotime($thisWeekFilterDate)); ?>)
                    </small>
                    <?php endif; ?>
                </h2>
                <span class="book-count">
                    <?php echo count($thisWeekBooks); ?> new books
                </span>
            </div>

            <p class="text-muted" style="margin-bottom: 20px;">
                Freshly added to our collection this week. Be the first to discover these new titles!
            </p>

            <div class="book-row">
                <?php if (!empty($thisWeekBooks) && is_array($thisWeekBooks)): ?>
                <?php foreach ($thisWeekBooks as $book): 
                        $title = $book['title'] ?? 'Untitled Book';
                        $author = $book['author'] ?? 'Unknown Author';
                        $image_url = $book['image_url'] ?? 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80';
                        $created_at = !empty($book['created_at']) ? date("M d", strtotime($book['created_at'])) : '';
                        
                        // Calculate freshness
                        $freshness = '';
                        if (!empty($book['created_at'])) {
                            $created = new DateTime($book['created_at']);
                            $now = new DateTime();
                            $interval = $created->diff($now);
                            $days = $interval->days;
                            
                            if ($days == 0) $freshness = 'TODAY';
                            elseif ($days == 1) $freshness = 'YESTERDAY';
                            else $freshness = $days . ' DAYS AGO';
                        }
                    ?>
                <div class="book-item">
                    <div style="position: relative;">
                        <img src="<?php echo htmlspecialchars($image_url); ?>"
                            alt="Cover of <?php echo htmlspecialchars($title); ?>" class="book-cover"
                            onerror="this.src='https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80'">
                        <div
                            class="time-badge <?php echo ($freshness == 'TODAY' || $freshness == 'YESTERDAY') ? 'hot-badge' : 'new-badge'; ?>">
                            <?php echo $freshness ?: 'NEW'; ?>
                        </div>
                    </div>
                    <div class="book-info">
                        <h3 class="book-title"><?php echo htmlspecialchars($title); ?></h3>
                        <p class="book-author"><?php echo htmlspecialchars($author); ?></p>
                        <?php if ($created_at): ?>
                        <small class="text-muted">Added: <?php echo $created_at; ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="no-books" style="width: 100%; text-align: center; padding: 30px;">
                    <h4>No New Books This Week</h4>
                    <p>Check back soon for new arrivals!</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- SECTION 2: Last 2 Months (Grouped by Genre) -->
        <div class="two-months-section">
            <div class="section-header">
                <h2 class="shelf-title">
                    📚 Recent Additions by Genre
                    <?php if (isset($twoMonthsFilterDate)): ?>
                    <small class="text-muted" style="font-size: 1rem;">
                        (last 2 months, since <?php echo date('M d', strtotime($twoMonthsFilterDate)); ?>)
                    </small>
                    <?php endif; ?>
                </h2>
                <span class="book-count">
                    <?php echo count($twoMonthsBooks); ?> books in <?php echo count($groupedBooks); ?> genres
                </span>
            </div>

            <p class="text-muted" style="margin-bottom: 20px;">
                Browse recently added books organized by genre. All books added in the last 2 months.
            </p>

            <?php if (!empty($groupedBooks)): ?>
            <?php foreach ($groupedBooks as $genre => $books): ?>
            <div class="genre-section">
                <h3 class="genre-header">
                    <?php echo htmlspecialchars($genre); ?>
                    <span style="float: right; font-size: 0.9rem; opacity: 0.9;">
                        <?php echo count($books); ?> books
                    </span>
                </h3>
                <div class="book-row" style="padding: 15px;">
                    <?php foreach ($books as $book): 
                            $title = $book['title'] ?? 'Untitled Book';
                            $author = $book['author'] ?? 'Unknown Author';
                            $image_url = $book['image_url'] ?? 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80';
                            $created_at = !empty($book['created_at']) ? date("M d", strtotime($book['created_at'])) : '';
                            
                            // Time indicator
                            $time_indicator = '';
                            if (!empty($book['created_at'])) {
                                $created = new DateTime($book['created_at']);
                                $now = new DateTime();
                                $interval = $created->diff($now);
                                $days = $interval->days;
                                
                                if ($days < 7) {
                                    $time_indicator = $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
                                } elseif ($days < 30) {
                                    $weeks = floor($days / 7);
                                    $time_indicator = $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
                                } else {
                                    $months = floor($days / 30);
                                    $time_indicator = $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
                                }
                            }
                        ?>
                    <div class="book-item">
                        <div style="position: relative;">
                            <img src="<?php echo htmlspecialchars($image_url); ?>"
                                alt="Cover of <?php echo htmlspecialchars($title); ?>" class="book-cover"
                                onerror="this.src='https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80'">
                            <?php if ($time_indicator): ?>
                            <div class="time-badge" style="background: #576574;">
                                <?php echo $time_indicator; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="book-info">
                            <h3 class="book-title"><?php echo htmlspecialchars($title); ?></h3>
                            <p class="book-author"><?php echo htmlspecialchars($author); ?></p>
                            <?php if ($created_at): ?>
                            <small class="text-muted">Added: <?php echo $created_at; ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="no-books"
                style="width: 100%; text-align: center; padding: 40px; background: white; border-radius: 8px;">
                <h4>No Recent Books in Last 2 Months</h4>
                <p>No books have been added to our catalog recently.</p>
                <p><a href="./main.php" class="btn btn-primary">Browse All Books</a></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    // Dropdown toggle functionality
    document.getElementById('profile-btn').addEventListener('click', function(e) {
        e.stopPropagation();
        const dropdown = document.getElementById('dropdownMenu');
        dropdown.style.display = dropdown.style.display === 'none' ? 'flex' : 'none';
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdownMenu');
        const profileBtn = document.getElementById('profile-btn');

        if (!profileBtn.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.style.display = 'none';
        }
    });

    // Close dropdown on scroll
    window.addEventListener('scroll', function() {
        document.getElementById('dropdownMenu').style.display = 'none';
    });
    </script>

</body>

</html>