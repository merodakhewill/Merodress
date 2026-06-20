    let isScrolling;
       window.addEventListener("scroll",() => {
         document.querySelectorAll(".fade-on-scroll").forEach(el => {
          el.classList.add("hidden");
         });
         clearTimeout(isScrolling);
         isScrolling = setTimeout(() => {
          document.querySelectorAll(".fade-on-scroll").forEach(el => {
          el.classList.remove("hidden");
         });
         },300);
       });
       const holdit = document.querySelector('.holdit');
       holdit.addEventListener('mouseover',() => {
          holdit.src = 'Copilot_20251020_223047.png';
          holdit.style.transform = 'scale(1.1)';
       });
       holdit.addEventListener('mouseout',() => {
          holdit.src = 'Copilot_20251020_223401.png';
          holdit.style.transform = 'scale(1)';
       });
       const heart = document.querySelector('.heart');
       heart.addEventListener('mouseover',() => {
          heart.src = 'ChatGPT Image 22 oct. 2025, 21_36_44.png';
          heart.style.transform = 'scale(1.1)';
       });
       heart.addEventListener('mouseout',() => {
          heart.src = 'Cœur blanc sur fond transparent.png';
          heart.style.transform = 'scale(1)';
       });
       const plus = document.querySelector('.plus');
       plus.addEventListener('mouseover',() => {
          plus.src = 'Copilot_20251022_223246.png';
          plus.style.transform = 'scale(1.1)';
       });
       plus.addEventListener('mouseout',() => {
          plus.src = 'Copilot_20251022_222600.png';
          plus.style.transform = 'scale(1)';
       });
        const it = document.querySelector('.it');
        const myContain = it.innerHTML;
        let turn = 0;
       function changeContain() {
        it.className = "newit";
        it.innerHTML = '<center><p>Available sizes<hr class="newline"></p><p class="sizec">XS S M<p></center><p>Category: Children, girl<hr class="newline2"></p><center><p>This product is made from high-quality materials, ensuring comfort and durability for your child.</p></center><img src="Copilot_20251023_013047.png" alt="cdOut" onclick="reshow()" class="cdOut">';
       const cdOut = document.querySelector('.cdOut');
       cdOut.addEventListener('mouseover',() => {
          cdOut.src = 'Copilot_20251023_013533.png';
          cdOut.style.boxShadow = '0px 0px 3px 3px white';
          cdOut.style.transform = 'scale(1.1)';
       });
       cdOut.addEventListener('mouseout',() => {
          cdOut.src = 'Copilot_20251023_013047.png';
          cdOut.style.boxShadow = '0px 0px 3px 3px rgba(60, 184, 233, 0.677)';
          cdOut.style.transform = 'scale(1)';
       });
       }
       function reshow(){
         it.innerHTML = myContain;
         it.className = "it";
           cdOut.addEventListener('mouseover',() => {
          cdOut.src = 'Copilot_20251023_013533.png';
          cdOut.style.boxShadow = '0px 0px 3px 3px white';
          cdOut.style.transform = 'scale(1.1)';
       });
       cdOut.addEventListener('mouseout',() => {
          cdOut.src = 'Copilot_20251023_013047.png';
          cdOut.style.boxShadow = '0px 0px 3px 3px rgba(60, 184, 233, 0.677)';
          cdOut.style.transform = 'scale(1)';
       });
       heart.addEventListener('mouseover',() => {
          heart.src = 'ChatGPT Image 22 oct. 2025, 21_36_44.png';
          heart.style.transform = 'scale(1.1)';
       });
       heart.addEventListener('mouseout',() => {
          heart.src = 'Cœur blanc sur fond transparent.png';
          heart.style.transform = 'scale(1)';
       });
       }
         
       
       
       

      
        
    
