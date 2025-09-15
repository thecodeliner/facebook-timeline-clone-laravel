document.addEventListener("DOMContentLoaded", function() {
    // Select the dropdown image
    const profileImg = document.querySelector(".fb-user-item > img");

    // Select the dropdown menu
    const dropdownMenu = document.querySelector(".fb-user-item .user-menu-dropdown");

    // Initially hide the dropdown
    dropdownMenu.style.display = "none";

    // Toggle dropdown on image click
    profileImg.addEventListener("click", (e) => {
      e.stopPropagation(); // Prevent document click from closing immediately
      if (dropdownMenu.style.display === "none") {
        dropdownMenu.style.display = "block";
      } else {
        dropdownMenu.style.display = "none";
      }
    });

    // Close dropdown when clicking outside
    document.addEventListener("click", () => {
      dropdownMenu.style.display = "none";
    });

    // Prevent closing when clicking inside the dropdown
    dropdownMenu.addEventListener("click", (e) => {
      e.stopPropagation();
    });
  });


  // button js 'post button'
  document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("toggleFormBtn");
    const form = document.getElementById("postForm");

    btn.addEventListener("click", () => {
      if (form.style.display === "none" || form.style.display === "") {
        form.style.display = "flex"; // show
        form.querySelector('input[name="title"]').focus();
      } else {
        form.style.display = "none"; // hide
      }
    });
  });

  //comment js
  document.addEventListener("DOMContentLoaded", () => {
    console.log("DOM loaded");
    const toggleButtons = document.querySelectorAll('.comment-toggle-btn[data-post-id]');

    console.log("Toggle buttons found:", toggleButtons.length);
    if (toggleButtons.length === 0) {
        console.warn("No comment toggle buttons with data-post-id found!");
        return;
    }

    toggleButtons.forEach(button => {
        button.addEventListener('click', () => {
            const postId = button.getAttribute('data-post-id');
            console.log("Toggle button clicked for post ID:", postId);
            const form = document.querySelector(`.comment-form[data-post-id="${postId}"]`);

            if (form) {
                console.log("Form found for post ID:", postId);
                form.classList.toggle('hidden');
                if (!form.classList.contains('hidden')) {
                    const textarea = form.querySelector('textarea');
                    if (textarea) {
                        textarea.focus();
                        console.log("Textarea focused");
                    } else {
                        console.error("Textarea not found in form for post ID:", postId);
                    }
                }
            } else {
                console.error("Comment form not found for post ID:", postId);
            }
        });
    });
});
