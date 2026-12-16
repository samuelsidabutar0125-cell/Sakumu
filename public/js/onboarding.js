const slider = document.querySelector(".fitur-slider");
  const semuaIndikator = document.querySelectorAll(".titik-indikator");

  function setTitikAktif(index) {
    semuaIndikator.forEach((grup) => {
      const titik = grup.querySelectorAll("span");
      titik.forEach((bulatan, i) => {
        bulatan.classList.toggle("aktif", i === index);
      });
    });
  }

  setTitikAktif(0);

  slider.addEventListener("scroll", () => {
    const index = Math.round(slider.scrollLeft / slider.clientWidth);
    setTitikAktif(index);
  });

  semuaIndikator.forEach((grup) => {
    grup.querySelectorAll("span").forEach((bulatan, i) => {
      bulatan.addEventListener("click", () => {
        slider.scrollTo({
          left: i * slider.clientWidth,
          behavior: "smooth",
        });
      });
    });
  });