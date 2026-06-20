// 🔹 Boutons sous-catégories
let first = document.querySelector('.first');
let second = document.querySelector('.second');
let third = document.querySelector('.third');
let fourth = document.querySelector('.fourth');
let fifth = document.querySelector('.fifth');

// 🔹 Catégorie sélectionnée
let selectedMainCategory = null;
let selectedSubCategory = null;

// 🔹 Affichage des sous-catégories selon la catégorie principale
function showPage(page) {
    selectedMainCategory = page; // enregistrer la catégorie principale
    selectedSubCategory = null;  // reset sous-catégorie

    if(page === 'Childry') {
        first.textContent = 'Tops & Tshirts';
        second.textContent = 'Pants & Shorts';
        third.textContent = 'Dresses & Skirts';
        fourth.textContent = 'Shoes Wear';
        fifth.textContent = 'Accessories';  
    } else if (page === 'Youthy') {
        first.textContent = 'Casual Wear';
        second.textContent = 'Street Style';
        third.textContent = 'School Look';
        fourth.textContent = 'Sportswear';
        fifth.textContent = 'Accessories'; 
    } else {
        first.textContent = 'Formal Wear';
        second.textContent = 'Casual Wear';
        third.textContent = 'Business Style';
        fourth.textContent = 'Evening Outfits';
        fifth.textContent = 'Accessories'; 
    }

    // 🔹 Réinitialiser la couleur des sous-catégories
    [first, second, third, fourth, fifth].forEach(btn => {
        btn.style.backgroundColor = "";
        btn.style.color = "";
    });

    filterProducts();
}

// 🔹 Gestion des boutons de catégorie principale
const groups = document.querySelectorAll(".group");
groups.forEach(group => {
  const kidd = group.querySelector(".Kidd");
  const verti1 = group.querySelector(".verti1");
  const verti2 = group.querySelector(".verti2");

  kidd.addEventListener("click", () => {
    document.querySelectorAll(".Kidd").forEach(k => {
      k.style.backgroundColor = "";
      k.style.color = "";
    });
    document.querySelectorAll(".verti1, .verti2").forEach(v => {
      v.style.backgroundColor = "";
    });

    kidd.style.backgroundColor = "rgba(13, 82, 180, 0.958)";
    kidd.style.color = "white";
    verti1.style.backgroundColor = "white";
    verti2.style.backgroundColor = "white";
  });
});

// 🔹 Gestion des sous-catégories
[first, second, third, fourth, fifth].forEach(btn => {
    btn.addEventListener("click", () => {
        // Réinitialiser tous les boutons sous-catégories
        [first, second, third, fourth, fifth].forEach(b => {
            b.style.backgroundColor = "";
            b.style.color = "";
        });

        // Surligner le bouton cliqué
        btn.style.backgroundColor = "rgba(13, 82, 180, 0.958)";
        btn.style.color = "white";

        // Enregistrer la sous-catégorie sélectionnée
        selectedSubCategory = btn.textContent;

        filterProducts();
    });
});

// 🔹 Fonction de filtrage des produits
function filterProducts() {
    const products = document.querySelectorAll(".product");

    products.forEach(p => {
        const newit = p.querySelector(".newit");
        if (!newit) return;

        const categoryText = newit.innerText.match(/Category:\s*(.*)/);
        const productCategory = categoryText ? categoryText[1].trim() : "";

        // Si aucune sélection, tout afficher
        if (!selectedMainCategory && !selectedSubCategory) {
            p.style.display = "block";
            return;
        }

        // Comparaison
        let main = selectedMainCategory ? selectedMainCategory.replace('y','') : "";
        let sub = selectedSubCategory ? selectedSubCategory : "";

        if (productCategory.includes(main) && (!sub || productCategory.includes(sub))) {
            p.style.display = "block";
        } else {
            p.style.display = "none";
        }
    });
}

// 🔹 Afficher tous les produits au chargement
window.addEventListener("DOMContentLoaded", () => {
    filterProducts();
});

// 🔹 Effets hover sur les images "holdit" et "heart"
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


// 🔹 Afficher détails produit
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
window.onload = function() {
    const params = new URLSearchParams(window.location.search);
    const cat = params.get('category'); // ex: 'Childry'
    if(cat) {
        showPage(cat); // afficher automatiquement cette catégorie
    }
};
document.addEventListener("DOMContentLoaded", () => {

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

    // Click → Like
    heart.addEventListener("click", () => {

      const productId = heart.dataset.productId;

      let xhr = new XMLHttpRequest();
      xhr.open("POST", "like.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

      xhr.onload = function () {
        if (this.status === 200) {

          if (this.responseText === "liked") {
            heart.classList.add("liked");
            heart.src = "ChatGPT Image 22 oct. 2025, 21_36_44.png";
          }

          else if (this.responseText === "unliked") {
            heart.classList.remove("liked");
            heart.src = "Cœur blanc sur fond transparent.png";
          }

          else if (this.responseText === "not_logged") {
            alert("You must be logged in to like a product.");
          }
        }
      };

      xhr.send("product_id=" + productId);
    });

  });

});
