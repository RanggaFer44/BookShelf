// bookflix.js - External JavaScript file

document.addEventListener("DOMContentLoaded", function () {
  // Add click events to book cards
  const bookCards = document.querySelectorAll(".book-card");

  bookCards.forEach((card) => {
    // Add click event
    card.addEventListener("click", function () {
      const title = this.querySelector(".book-title").textContent;
      showBookDetails(title);
    });

    // Add keyboard navigation support
    card.setAttribute("tabindex", "0");
    card.addEventListener("keypress", function (e) {
      if (e.key === "Enter" || e.key === " ") {
        this.click();
      }
    });
  });

  // Auto-scroll rows on hover near edges
  const rows = document.querySelectorAll(".books-container");
  rows.forEach((row) => {
    row.addEventListener("mousemove", function (e) {
      const rect = this.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const width = rect.width;

      // If mouse is within 50px of right edge, scroll right
      if (x > width - 50) {
        this.scrollLeft += 5;
      }
      // If mouse is within 50px of left edge, scroll left
      else if (x < 50 && this.scrollLeft > 0) {
        this.scrollLeft -= 5;
      }
    });
  });

  // Add search functionality if search input exists
  const searchInput = document.getElementById("searchInput");
  if (searchInput) {
    searchInput.addEventListener("input", function () {
      filterBooks(this.value);
    });
  }

  // Add genre filter functionality
  const genreButtons = document.querySelectorAll(".genre-filter");
  genreButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const genre = this.getAttribute("data-genre");
      filterByGenre(genre);
    });
  });

  // Initialize any additional features
  initializeBookHoverEffects();
});

// Function to show book details
function showBookDetails(title) {
  // In a real app, this would open a modal or navigate to a details page
  alert(
    "You selected: " +
      title +
      "\n\nThis would typically open a book details page."
  );

  // For a better user experience, you could implement a modal:
  // openBookModal(title);
}

// Function to filter books by search term
function filterBooks(searchTerm) {
  const bookCards = document.querySelectorAll(".book-card");
  const searchLower = searchTerm.toLowerCase();

  bookCards.forEach((card) => {
    const title = card.querySelector(".book-title").textContent.toLowerCase();
    const author = card.getAttribute("data-author") || "";
    const authorLower = author.toLowerCase();

    if (title.includes(searchLower) || authorLower.includes(searchLower)) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
}

// Function to filter books by genre
function filterByGenre(genre) {
  const bookRows = document.querySelectorAll(".book-row");

  if (genre === "all") {
    // Show all books
    bookRows.forEach((row) => {
      row.style.display = "block";
    });
  } else {
    // Show only books in the selected genre
    bookRows.forEach((row) => {
      const rowGenre = row.querySelector("h2").textContent;
      if (rowGenre.toLowerCase() === genre.toLowerCase()) {
        row.style.display = "block";
      } else {
        row.style.display = "none";
      }
    });
  }
}

// Function to initialize hover effects
function initializeBookHoverEffects() {
  const bookCards = document.querySelectorAll(".book-card");

  // Add mouseenter/mouseleave effects for better UX
  bookCards.forEach((card) => {
    card.addEventListener("mouseenter", function () {
      this.style.zIndex = "10";
    });

    card.addEventListener("mouseleave", function () {
      setTimeout(() => {
        this.style.zIndex = "1";
      }, 300);
    });
  });
}

// Function to open a book modal (for future enhancement)
function openBookModal(bookId) {
  // This would typically fetch book details from an API
  fetch(`/api/book-details.php?id=${bookId}`)
    .then((response) => response.json())
    .then((data) => {
      // Create and show modal with book details
      showModal(data);
    })
    .catch((error) => {
      console.error("Error fetching book details:", error);
    });
}

// Function to show a modal
function showModal(bookData) {
  // Create modal HTML dynamically
  const modalHTML = `
        <div class="modal-overlay">
            <div class="modal-content">
                <button class="close-modal">&times;</button>
                <div class="modal-body">
                    <img src="${bookData.image_url}" alt="${bookData.title}">
                    <div class="modal-text">
                        <h2>${bookData.title}</h2>
                        <p class="author">By ${bookData.author}</p>
                        <p class="genre">${bookData.genre}</p>
                        <p class="description">${
                          bookData.description || "No description available."
                        }</p>
                        <button class="add-to-list">Add to My List</button>
                    </div>
                </div>
            </div>
        </div>
    `;

  // Add to document
  document.body.insertAdjacentHTML("beforeend", modalHTML);

  // Add event listener to close button
  document.querySelector(".close-modal").addEventListener("click", closeModal);
  document
    .querySelector(".modal-overlay")
    .addEventListener("click", function (e) {
      if (e.target === this) closeModal();
    });
}

// Function to close modal
function closeModal() {
  const modal = document.querySelector(".modal-overlay");
  if (modal) {
    modal.remove();
  }
}
