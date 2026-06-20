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

// Effet sur les cœurs
document.querySelectorAll(".heart").forEach(heart => {
  heart.addEventListener("mouseover", () => {
    heart.src = "ChatGPT Image 22 oct. 2025, 21_36_44.png";
    heart.style.transform = "scale(1.1)";
  });
  heart.addEventListener("mouseout", () => {
    heart.src = "Cœur blanc sur fond transparent.png";
    heart.style.transform = "scale(1)";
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
<script>
document.querySelectorAll(".heart").forEach(heart => {

  heart.addEventListener("click", () => {
    const productId = heart.dataset.product;

    fetch("like.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "product_id=" + productId
    })
    .then(res => res.json())
    .then(data => {

      if (data.status === "not_logged") {
        alert("Please login to like this product");
        return;
      }

      if (data.status === "liked") {
        document.getElementById("likes-" + productId).innerText = data.total;
        heart.src = "ChatGPT Image 22 oct. 2025, 21_36_44.png";
      }
    });
  });

});
</script>
s