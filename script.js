const hero = document.getElementById("hero");

// Image list with unique AOS animations
const backgrounds = [
  {
    image: "url('Assets/1.png')",
    animation: "fade-in"
  },
  {
    image: "url('Assets/2.png')",
    animation: "zoom-in"
  },
  {
    image: "url('Assets/3.png')",
    animation: "fade-up"
  }//,
//   {
//     image: "url('img4.jpg')",
//     animation: "flip-left"
//   }
];

let index = 0;

function changeBackground() {
  const current = backgrounds[index];
  hero.style.backgroundImage = current.image;

  const content = document.querySelector("#hero .content");

  // Remove previous AOS class
  content.setAttribute("data-aos", current.animation);
  AOS.refresh();

  index = (index + 1) % backgrounds.length;
}

changeBackground();
setInterval(changeBackground, 4000); // change every 4s
