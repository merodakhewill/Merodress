let isScrolling;
window.addEventListener("scroll", () => {
  document.querySelectorAll(".fade-on-scroll").forEach(el => {
    el.classList.add("hidden");
  });
  clearTimeout(isScrolling);
  isScrolling = setTimeout(() => {
    document.querySelectorAll(".fade-on-scroll").forEach(el => {
      el.classList.remove("hidden");
    });
  }, 300);
});


document.querySelectorAll(".holdit").forEach(holdit => {
  holdit.addEventListener("mouseover", () => {
    holdit.src = "Copilot_20251020_223047.png";
    holdit.style.transform = "scale(1.1)";
  });
  holdit.addEventListener("mouseout", () => {
    holdit.src = "Copilot_20251020_223401.png";
    holdit.style.transform = "scale(1)";
  });
});

// Effet sur les boutons "plus"
document.querySelectorAll(".plus").forEach(plus => {
  plus.addEventListener("mouseover", () => {
    plus.src = "Copilot_20251022_223246.png";
    plus.style.transform = "scale(1.1)";
  });
  plus.addEventListener("mouseout", () => {
    plus.src = "Copilot_20251022_222600.png";
    plus.style.transform = "scale(1)";
  });
});

// Fonction : afficher le détail d’un produit
function changeContain(img) {
  const product = img.closest(".product");
  const it = product.querySelector(".it");
  const newit = product.querySelector(".newit");
  it.style.display = "none";
  newit.style.display = "block";

  const cdOut = product.querySelector(".cdOut");
  if (cdOut) {
    cdOut.addEventListener("mouseover", () => {
      cdOut.src = "Copilot_20251023_013533.png";
      cdOut.style.boxShadow = "0px 0px 3px 3px white";
      cdOut.style.transform = "scale(1.1)";
    });
    cdOut.addEventListener("mouseout", () => {
      cdOut.src = "Copilot_20251023_013047.png";
      cdOut.style.boxShadow = "0px 0px 3px 3px rgba(60, 184, 233, 0.677)";
      cdOut.style.transform = "scale(1)";
    });
  }
}


function reshow(img) {
  const product = img.closest(".product");
  const it = product.querySelector(".it");
  const newit = product.querySelector(".newit");
  it.style.display = "block";
  newit.style.display = "none";
}


function getForm() {
  const myForm = document.getElementById("myForm");
  if (myForm.style.display === "none" || myForm.style.display === "") {
    myForm.style.display = "block";
  } else {
    myForm.style.display = "none";
  }
}


function getMenu() {
  const menConn = document.querySelector(".menConn");
  if (menConn.style.display === "none" || menConn.style.display === "") {
    menConn.style.display = "block";
  } else {
    menConn.style.display = "none";    
  }
}
function searchProducts() {
    let query = document.getElementById("searchInput").value.trim();

    if (query.length === 0) {
        document.getElementById("searchResults").innerHTML = "";
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "searchProducts.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
        document.getElementById("searchResults").innerHTML = this.responseText;
    };

    xhr.send("query=" + encodeURIComponent(query));
}
/*
document.querySelectorAll(".heart").forEach(heart => {

  // Hover
  heart.addEventListener("mouseover", () => {
    if (!heart.classList.contains("liked")) {
      heart.src = "ChatGPT Image 22 oct. 2025, 21_36_44.png";
    }
    heart.style.transform = "scale(1.1)";
  });

  heart.addEventListener("mouseout", () => {
    if (!heart.classList.contains("liked")) {
      heart.src = "Cœur blanc sur fond transparent.png";
    }
    heart.style.transform = "scale(1)";
  });

  // Click → rester rempli
  heart.addEventListener("click", () => {
    heart.classList.toggle("liked");

    if (heart.classList.contains("liked")) {
      heart.src = "ChatGPT Image 22 oct. 2025, 21_36_44.png"; // bleu
    } else {
      heart.src = "Cœur blanc sur fond transparent.png"; // blanc
    }
  });

});
*/
document.querySelectorAll(".heart").forEach(heart => {

  heart.addEventListener("click", () => {

    const productId = heart.dataset.productId;

    // AJAX
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "likeProduct.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onload = function () {
      if (this.responseText === "not_logged") {
        alert("You must be logged in to like a product.");
        return;
      }

      if (this.responseText === "liked") {
        heart.classList.add("liked");
        heart.src = "ChatGPT Image 22 oct. 2025, 21_36_44.png";
      }

      if (this.responseText === "unliked") {
        heart.classList.remove("liked");
        heart.src = "Cœur blanc sur fond transparent.png";
      }
    };

    xhr.send("product_id=" + productId);
  });

});
