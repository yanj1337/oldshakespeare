const swiper = new Swiper(".swiper", {
  // Optional parameters
  direction: "horizontal",
  loop: true,
  autoplay: {
    delay: 6000,
  },
  crossFade: true,

  pagination: {
    el: ".swiper-pagination",
  },

  // Navigation arrows
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

let menuItem = document.getElementsByClassName("index-wrapper-btn");
let menuItemText = document.getElementsByClassName("index-wrapper-btn-text");
let menuItemOverlay = document.getElementsByClassName(
  "index-wrapper-btn-overlay"
);

let menuCard = document.getElementsByClassName("menu-card");
let buttonAddCart = document.getElementsByClassName("button-add-cart");

try {
  for (let i = 0; i < menuItem.length; i++) {
    menuItem[i].addEventListener("mouseenter", function () {
      menuItemText[i].classList.add("hidden-block");
      menuItemOverlay[i].classList.add("hidden-block");
    });

    menuItem[i].addEventListener("mouseleave", function () {
      menuItemText[i].classList.remove("hidden-block");
      menuItemOverlay[i].classList.remove("hidden-block");
    });
  }
} catch (error) {
  console.log(error + "не загружена главная страница"); // выведет о чем ошибка
  //Но, можно ничего не писать вообще в блоке catch
}

try {
  for (let i = 0; i < buttonAddCart.length; i++) {
    buttonAddCart[i].addEventListener("mouseenter", function () {
      buttonAddCart[i].classList.add("hidden-block");
    });

    buttonAddCart[i].addEventListener("mouseleave", function () {
      buttonAddCart[i].classList.remove("hidden-block");
    });
  }
} catch (error) {
  console.log(error + "не загружена страница с меню заказом");
}

let categoryImg = document.querySelectorAll(".card-img");
let zoomedElement = null;
categoryImg.forEach((element) => {
  element.addEventListener("click", function () {
    if (zoomedElement === null) {
      element.classList.add("zoom");
      zoomedElement = element;
    } else if (zoomedElement === element) {
      element.classList.remove("zoom");
      zoomedElement = null;
    } else {
      alert(
        "Please close the currently open image before opening another one."
      );
    }
  });
});

window.addEventListener("scroll", function () {
  const header = document.querySelector("header");
  let scroll = 20;

  if (window.pageYOffset > scroll) {
    header.style.backgroundColor = "rgb(25, 25, 25)"; // Новый цвет фона шапки
  } else {
    header.style.backgroundColor = "transparent"; // Вернуть прозрачный фон
  }
});

document.getElementById("burger").addEventListener("click", function () {
  document.querySelector(".header").classList.toggle("open");
});

document.addEventListener("DOMContentLoaded", function () {
  var excludedDays = [2]; // Индекс дня недели (вторник - 2)
  var dateField = document.getElementById("your-date-field");

  dateField.addEventListener("change", function () {
    var selectedDate = new Date(this.value);
    var selectedDay = selectedDate.getDay(); // Получаем день недели (0 - воскресенье, 1 - понедельник, и так далее)

    if (excludedDays.includes(selectedDay)) {
      alert("We are not working on Tuesday.");
      this.value = ""; // Сбрасываем значение поля даты
    }
  });
});
