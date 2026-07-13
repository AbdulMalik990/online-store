// let button = document.getElementById("mybutton");
// button.addEventListener('click' , () =>{
//     alert("Hello Again");
// })

let lo = document.getElementsByClassName(".logo");
lo.style.fontsize = "200px";
lo.style.fontweight = 700;


//       menu تظهر عند تصغير الصفحه
const menuToggle = document.getElementById('menu-toggle');
    const navList = document.getElementById('nav-list');

    menuToggle.addEventListener('click', () => {
      navList.classList.toggle('active');
    });


// login

    const form = document.getElementById('registerForm');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const errorMsg = document.getElementById('errorMsg');

    form.addEventListener('submit', function(e) {
      if (password.value !== confirmPassword.value) {
        e.preventDefault();
        errorMsg.textContent = 'Passwords do not match.';
      } else {
        errorMsg.textContent = 'password do not match';
      }
    });


  $('#theme-toggler').click(function(){
    $(this).toggleClass('fa-sun');
    $('body').toggleClass('dark-theme');
  });

