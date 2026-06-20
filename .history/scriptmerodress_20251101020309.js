    console.log("script chargé");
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
       const heart = document.querySelectorAll('.heart');
       heart.forEach(hear => hear.addEventListener('mouseover',() => {
          hear.src = 'ChatGPT Image 22 oct. 2025, 21_36_44.png';
          hear.style.transform = 'scale(1.1)';
       }));
       heart.forEach(hear =>
       hear.addEventListener('mouseout',() => {
          hear.src = 'Cœur blanc sur fond transparent.png';
          hear.style.transform = 'scale(1)';
       }));
       const plus = document.querySelector('.plus');
       plus.addEventListener('mouseover',() => {
          plus.src = 'Copilot_20251022_223246.png';
          plus.style.transform = 'scale(1.1)';
       });
       plus.addEventListener('mouseout',() => {
          plus.src = 'Copilot_20251022_222600.png';
          plus.style.transform = 'scale(1)';
       });
       
       function changeContain(img){
        const product = img.closest('.product');
        document.querySelector('.it').style.display = 'none';
        document.querySelector('.newit').style.display = 'block';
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
         
       function reshow(img){
        const product = img.closest('.product');
        document.querySelector('.it').style.display = 'block';
        document.querySelector('.newit').style.display = 'none';
       }
       
       function getForm(){
         const myForm = document.querySelector('.myForm');
         if(myForm.style.display === "none" || myForm.style.display ===""){
            myForm.style.display = "block";
         }else{
            myForm.style.display = "none";
         }
       }
         
       
       
       

      
        
    
