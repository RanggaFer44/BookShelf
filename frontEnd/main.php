<?php
// Database configuration - MUST BE AT THE VERY TOP, BEFORE ANY OUTPUT
require_once '../config.php'; // Adjust path as needed

// Debug: Check if config is loaded
if (!defined('SUPABASE_URL')) {
    die('Config file not loaded properly. Check the path to config.php');
}

// Function to fetch books from Supabase
function fetchBooksFromSupabase() {
    // Supabase URL for your books table
    $url = SUPABASE_URL . '/rest/v1/books?select=id,title,author,genre,image_url,created_at,release_date,rating&order=created_at.desc';
    
    // Set up cURL request
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Content-Type: application/json'
    ]);
    
    // For debugging - remove in production
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    
    // Debug cURL error
    if (curl_errno($ch)) {
        $error_msg = 'cURL Error: ' . curl_error($ch);
        error_log($error_msg);
        curl_close($ch);
        return ['error' => $error_msg];
    }
    
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Debug HTTP code
    if ($httpCode !== 200) {
        $error_msg = 'HTTP Error: ' . $httpCode;
        error_log($error_msg);
        return ['error' => $error_msg, 'http_code' => $httpCode];
    }
    
    $books = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error_msg = 'JSON Error: ' . json_last_error_msg();
        error_log($error_msg);
        return ['error' => $error_msg];
    }
    
    return $books;
}

// Test connection first
$connectionTest = testSupabaseConnection();

// Fetch all books from Supabase
$result = fetchBooksFromSupabase();

// Check if there was an error
if (isset($result['error'])) {
    $allBooks = [];
    $errorMessage = $result['error'];
} else {
    $allBooks = $result;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookShelf</title>
    <link rel="stylesheet" href="styling/main.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
    body {
        padding-top: 70px;
    }

    .debug-info {
        position: fixed;
        bottom: 10px;
        right: 10px;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 10px;
        border-radius: 5px;
        font-size: 12px;
        z-index: 9999;
        max-width: 300px;
    }
    </style>
</head>

<body>
    <!-- Debug Information (remove in production) -->
    <div class="debug-info">
        Connection: <?php echo htmlspecialchars($connectionTest); ?><br>
        Books found: <?php echo is_array($allBooks) ? count($allBooks) : 'Error'; ?><br>
        <?php if (isset($errorMessage)): ?>
        Error: <?php echo htmlspecialchars($errorMessage); ?>
        <?php endif; ?>
    </div>

    <!-- Header/Navbar -->
    <header id="navigate" style="position: fixed; top: 0; left: 0; right: 0; z-index: 1000;">
        <a href="/#">
            <h2>BookShelf</h2>
        </a>
        <span class="navMenu">
            <a href="/#">Home</a>
            <a href="/#">About Us</a>
            <a href="/#">New Comers</a>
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
                <button class="dropdown-btn">Log In</button>
                <button class="dropdown-btn">Sign Up</button>
            </div>
        </div>
    </header>

    <div id="shelf">
        <!-- Debug section for developers -->
        <?php if (isset($errorMessage)): ?>
        <div style="background: #ffcccc; padding: 20px; margin: 20px; border-radius: 5px;">
            <h3>Database Connection Error</h3>
            <p><?php echo htmlspecialchars($errorMessage); ?></p>
            <p>Check:
                1. Supabase URL and Key in config.php<br>
                2. Table name is "books" (lowercase)<br>
                3. Columns exist: id, title, author, genre, image_url, created_at<br>
                4. CORS is enabled in Supabase settings
            </p>
        </div>
        <?php endif; ?>

        <!-- Recommended For You Section -->
        <div class="shelf-section">
            <h2 class="shelf-title">Recommended For You</h2>
            <div class="book-row">
                <?php
                if (!empty($allBooks) && is_array($allBooks)): 
                    $recommendedBooks = array_slice($allBooks, 0, 10);
                    foreach ($recommendedBooks as $book): 
                        // Handle missing fields
                        $title = $book['title'] ?? 'Untitled';
                        $author = $book['author'] ?? 'Unknown Author';
                        $image_url = $book['image_url'] ?? 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80';
                        $release_date = !empty($book['release_date']) ? 
                            date("M d, Y", strtotime($book['release_date'])) : 
                            'Unknown';
                        $rating = isset($book['rating']) ? number_format($book['rating'], 1) : 'N/A';
                        $genre = $book['genre'] ?? 'Unknown';
                ?>
                <div class="book-item">
                    <img src="<?php echo htmlspecialchars($image_url); ?>"
                        alt="Cover of <?php echo htmlspecialchars($title); ?>" class="book-cover"
                        onerror="this.src='https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80'">
                    <div class="book-info">
                        <h3 class="book-title"><?php echo htmlspecialchars($title); ?></h3>
                        <p class="book-author"><?php echo htmlspecialchars($author); ?></p>
                        <p class="book-release">Released: <?php echo $release_date; ?></p>
                        <div class="book-rating">★ <?php echo $rating; ?></div>
                        <small class="book-genre"><?php echo htmlspecialchars($genre); ?></small>
                    </div>
                </div>
                <?php 
                    endforeach;
                else: 
                ?>
                <div class="no-books">
                    No books available in the database.<br>
                    <small>Connection test: <?php echo htmlspecialchars($connectionTest); ?></small>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Categories Sections -->
        <?php
        if (!empty($allBooks) && is_array($allBooks)):
            // Get unique genres from database
            $allGenres = [];
            foreach ($allBooks as $book) {
                if (!empty($book['genre'])) {
                    $allGenres[] = $book['genre'];
                }
            }
            $uniqueGenres = array_unique($allGenres);
            $categories = !empty($uniqueGenres) ? $uniqueGenres : ["Fiction", "Science Fiction", "Fantasy", "Mystery", "Romance"];
            
            foreach ($categories as $category):
                // Filter books by genre from database
                $categoryBooks = array_filter($allBooks, function($book) use ($category) {
                    return isset($book['genre']) && strtolower($book['genre']) === strtolower($category);
                });
        ?>
        <div class="shelf-section">
            <h2 class="shelf-title"><?php echo htmlspecialchars($category); ?></h2>
            <div class="book-row">
                <?php 
                    if (!empty($categoryBooks)): 
                        foreach (array_slice($categoryBooks, 0, 8) as $book):
                            $title = $book['title'] ?? 'Untitled';
                            $image_url = $book['image_url'] ?? 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80';
                            $release_date = !empty($book['release_date']) ? 
                                date("M d, Y", strtotime($book['release_date'])) : 
                                'Unknown';
                    ?>
                <div class="book-item">
                    <img src="<?php echo htmlspecialchars($image_url); ?>"
                        alt="Cover of <?php echo htmlspecialchars($title); ?>" class="book-cover"
                        onerror="this.src='https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80'">
                    <div class="book-info">
                        <h3 class="book-title"><?php echo htmlspecialchars($title); ?></h3>
                        <p class="book-release"><?php echo $release_date; ?></p>
                        <p class="book-genre"><?php echo htmlspecialchars($book['genre'] ?? 'Unknown'); ?></p>
                    </div>
                </div>
                <?php 
                        endforeach;
                    else: 
                    ?>
                <div class="no-books">No books found in <?php echo htmlspecialchars($category); ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php 
            endforeach;
        endif; 
        ?>

        <!-- New Releases Section -->
        <div class="shelf-section">
            <h2 class="shelf-title">New Releases</h2>
            <div class="book-row">
                <?php
                if (!empty($allBooks) && is_array($allBooks)):
                    // Sort books by created_at date (newest first)
                    usort($allBooks, function($a, $b) {
                        $dateA = isset($a['created_at']) ? strtotime($a['created_at']) : 0;
                        $dateB = isset($b['created_at']) ? strtotime($b['created_at']) : 0;
                        return $dateB - $dateA;
                    });
                    
                    foreach (array_slice($allBooks, 0, 8) as $book):
                        $title = $book['title'] ?? 'Untitled';
                        $image_url = $book['image_url'] ?? 'https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80';
                        $release_date = !empty($book['release_date']) ? 
                            date("M d, Y", strtotime($book['release_date'])) : 
                            'Unknown';
                ?>
                <div class="book-item">
                    <img src="<?php echo htmlspecialchars($image_url); ?>"
                        alt="Cover of <?php echo htmlspecialchars($title); ?>" class="book-cover"
                        onerror="this.src='https://images.unsplash.com/photo-1541963463532-d68292c34b19?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80'">
                    <div class="book-info">
                        <h3 class="book-title"><?php echo htmlspecialchars($title); ?></h3>
                        <p class="book-release"><?php echo $release_date; ?></p>
                        <p class="book-added">Added: <?php 
                                echo isset($book['created_at']) ? 
                                date("M d, Y", strtotime($book['created_at'])) : 
                                'Recently'; 
                            ?></p>
                    </div>
                </div>
                <?php 
                    endforeach;
                else: 
                ?>
                <div class="no-books">No books available in the database.</div>
                <?php endif; ?>
            </div>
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