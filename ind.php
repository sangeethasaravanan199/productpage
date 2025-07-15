<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>WestWynad- Species</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="keywords" />
    <meta content="" name="description" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap"
      rel="stylesheet"
    />

    <!-- Icon Font Stylesheet -->
    <link
      rel="stylesheet"
      href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
      rel="stylesheet"
    />

    <!-- Libraries Stylesheet -->
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet" />
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet" />
    <style>
    @media (max-width: 576px) {
      .modal-dialog {
        max-width: 100%;
        margin: 0;
      }
      .modal-content {
        border-radius: 0;
      }
      #related-images-container img {
        width: 100%;
        max-height: 250px;
        height: 200px;
        object-fit: cover;
      }
    }
  </style>
  </head>

  <body>
    <!-- Spinner Start -->
    <div
      id="spinner"
      class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center"
    >
      <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar start -->
    <div class="container-fluid fixed-top bg-white shadow-sm">
      <div class="container px-0">
        <nav class="navbar navbar-expand-lg navbar-light custom-navbar-bg">
          <!-- Brand -->
          <a class="navbar-brand" href="index.html">
            <h1 class="display-6 m-0">WestWynad-Species</h1>
          </a>

          <!-- Mobile Toggle Button (left side) -->
          <button
            class="navbar-toggler ms-auto d-lg-none"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#mobileNav"
          >
            <span class="fa fa-bars text-primary"></span>
          </button>

          <!-- Desktop Menu (shown only on lg and up) -->
          <div
            class="collapse navbar-collapse justify-content-center d-none d-lg-flex"
          >
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link active" href="index.html">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="shop-detail.html">About Us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="shop.html">Products</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="contact.html">Contact Us</a>
              </li>
            </ul>
          </div>
        </nav>
      </div>

      <!-- Offcanvas Mobile Menu (left side) -->
      <div
        class="offcanvas offcanvas-start d-lg-none"
        tabindex="-1"
        id="mobileNav"
      >
        <div class="offcanvas-header">
          <h5 class="offcanvas-title text-primary">Fruitables</h5>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
          ></button>
        </div>
        <div class="offcanvas-body">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link active" href="index.html">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="shop-detail.html">About Us</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="shop.html">Products</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contact.html">Contact Us</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <!-- Navbar End -->

    <!-- Modal Search Start -->
    <!-- <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center">
                        <div class="input-group w-75 mx-auto d-flex">
                            <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
    <!-- Modal Search End -->

    <!-- Hero Start -->
    <!-- Full Width Carousel Section -->
    <div
      class="w-100 d-flex justify-content-center my-4"
      style="padding-top: 100px"
    >
      <div
        id="carouselId"
        class="carousel slide position-relative w-100 shadow-lg rounded overflow-hidden"
        data-bs-ride="carousel"
        style="
          max-width: 90%;
          height: 500px;
          background: linear-gradient(135deg, #ffffff, #f0f4f8);
          padding: 10px;
        "
      >
        <div class="carousel-inner h-100">
          <div class="carousel-item active h-100">
            <img
              src="img/c2.jpeg"
              class="d-block w-100 h-100 object-fit-contain"
              alt="First slide"
            />
          </div>
          <div class="carousel-item h-100">
            <img
              src="img/pepper2.jpeg"
              class="d-block w-100 h-100"
              alt="Second slide"
            />
          </div>
          <div class="carousel-item h-100">
            <img
              src="img/pp1.jpeg"
              class="d-block w-100 h-100"
              alt="Pepper"
            />
          </div>
          <div class="carousel-item h-100">
            <img
              src="img/termuric.jpg"
              class="d-block w-100 h-100"
              alt="Pepper Plant"
            />
          </div>
          <div class="carousel-item h-100">
            <img
              src="img/kerala_coffee.jpg"
              class="d-block w-100 h-100"
              alt="Matta Rice"
            />
          </div>
          <div class="carousel-item h-100">
            <img
              src="img/kerala_matta_rice.jpg"
              class="d-block w-100 h-100"
              alt="Ginger"
            />
          </div>
          <div class="carousel-item h-100">
            <img
              src="img/ginger.jpg"
              class="d-block w-100 h-100"
              alt="Coffee"
            />
          </div>
        </div>

        <!-- Controls -->
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#carouselId"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#carouselId"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>

    <!-- Hero End -->

    <!-- Featurs Section Start -->
    <!-- <div class="container-fluid featurs py-5">
      <div class="container py-5">
        <div class="row g-4">
          <div class="col-md-6 col-lg-3">
            <div class="featurs-item text-center rounded bg-light p-4">
              <div
                class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto"
              >
                <i class="fas fa-car-side fa-3x text-white"></i>
              </div>
              <div class="featurs-content text-center">
                <h5>Free Shipping</h5>
                <p class="mb-0">Free on order over $300</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="featurs-item text-center rounded bg-light p-4">
              <div
                class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto"
              >
                <i class="fas fa-user-shield fa-3x text-white"></i>
              </div>
              <div class="featurs-content text-center">
                <h5>Security Payment</h5>
                <p class="mb-0">100% security payment</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="featurs-item text-center rounded bg-light p-4">
              <div
                class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto"
              >
                <i class="fas fa-exchange-alt fa-3x text-white"></i>
              </div>
              <div class="featurs-content text-center">
                <h5>30 Day Return</h5>
                <p class="mb-0">30 day money guarantee</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="featurs-item text-center rounded bg-light p-4">
              <div
                class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto"
              >
                <i class="fa fa-phone-alt fa-3x text-white"></i>
              </div>
              <div class="featurs-content text-center">
                <h5>24/7 Support</h5>
                <p class="mb-0">Support every time fast</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> -->
    <!-- Featurs Section End -->

    <!-- Fruits Shop Start-->
    <div class="container-fluid fruite py-5">
      <div class="container py-1">
        <div class="tab-class text-center">
          <div class="row g-4">
            <div class="col-lg-4 text-start">
              <h1>Our Products</h1>
            </div>
            <div class="col-lg-8 text-end">
              <ul class="nav nav-pills d-inline-flex text-center mb-5">
                <li class="nav-item">
                  <a
                    class="d-flex m-2 py-2 bg-light rounded-pill active"
                    data-bs-toggle="pill"
                    href="#tab-1"
                  >
                    <span class="text-dark" style="width: 130px"
                      >All Products</span
                    >
                  </a>
                </li>
                <li class="nav-item">
                  <a
                    class="d-flex py-2 m-2 bg-light rounded-pill"
                    data-bs-toggle="pill"
                    href="#tab-2"
                  >
                    <span class="text-dark" style="width: 130px"
                      >Black Pepper</span
                    >
                  </a>
                </li>
                <li class="nav-item">
                  <a
                    class="d-flex m-2 py-2 bg-light rounded-pill"
                    data-bs-toggle="pill"
                    href="#tab-3"
                  >
                    <span class="text-dark" style="width: 130px"
                      >Pure Turmeric</span
                    >
                  </a>
                </li>
                <li class="nav-item">
                  <a
                    class="d-flex m-2 py-2 bg-light rounded-pill"
                    data-bs-toggle="pill"
                    href="#tab-4"
                  >
                    <span class="text-dark" style="width: 130px"
                      >Kerala Coffee</span
                    >
                  </a>
                </li>
                <li class="nav-item">
                  <a
                    class="d-flex m-2 py-2 bg-light rounded-pill"
                    data-bs-toggle="pill"
                    href="#tab-5"
                  >
                    <span class="text-dark" style="width: 130px"
                      >Kerala Matta Rice</span
                    >
                  </a>
                </li>
                <li class="nav-item">
                  <a
                    class="d-flex m-2 py-2 bg-light rounded-pill"
                    data-bs-toggle="pill"
                    href="#tab-6"
                  >
                    <span class="text-dark" style="width: 130px"
                      >Kerala Tamarind</span
                    >
                  </a>
                </li>
                <li class="nav-item">
                  <a
                    class="d-flex m-2 py-2 bg-light rounded-pill"
                    data-bs-toggle="pill"
                    href="#tab-7"
                  >
                    <span class="text-dark" style="width: 130px"
                      >Kerala Ginger</span
                    >
                  </a>
                </li>
              </ul>
            </div>
          </div>
          <div class="tab-content">
            <div id="tab-1" class="tab-pane fade show p-0 active">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="row g-4">
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/pepper.jpg"
                            class="img-fluid w-100 rounded-top open open-related"
                            alt=""
                            data-related='["img/pepper1.JPEG", "img/pepper2.jpeg", "img/pepper3.jpg", "img/pepper4.jpg"]'
                            class="img-fluid"
                            style="height: 200px; width: auto; object-fit: cover;"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Pepper
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Black Pepper</h4>
                          <p style="text-align: justify;">
                            Spice up your meals with bold, handpicked black pepper straight from Kerala's Western Ghats.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/termuric.jpg"
                            class="img-fluid w-100 rounded-top open open-related"
                            alt=""
                            class="img-fluid"
                             data-related='["img/termuric1.jpg", "img/termuric2.jpg", "img/termuric3.jpg", "img/termuric4.jpg"]'
                            style="height: 200px; width: auto; object-fit: cover;"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                         Pure Termuric
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Pure Turmeric</h4>
                          <p style="text-align: justify;" >
                            Bright, earthy turmeric from Kerala, known for its purity, color and medicinal properties.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/c1.jpg"
                            class="img-fluid w-100 rounded-top open open-related"
                            alt=""
                            class="img-fluid"
                             data-related='["img/c2.JPEG", "img/c3.jpeg", "img/c4.jpg", "img/c5.jpg"]'
                            style="height: 200px; width: auto; object-fit: cover;"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Kerala Coffee</h4>
                          <p style="text-align: justify;">
                            Aromatic and full-bodied, this traditional Kerala coffee delivers a rich and robust brew.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/kerala_matta_rice.jpg"
                            class="img-fluid w-100 rounded-top open open-related"
                            alt=""
                            class="img-fluid"
                             data-related='["img/pepper1.JPEG", "img/pepper2.jpeg", "img/pepper3.jpeg", "img/pepper4.jpg"]'
                            style="height: 200px; width: auto; object-fit: cover;"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>kerala Matta Rice</h4>
                          <p style="text-align: justify;">
                            Nutty and wholesome, Kerala Matta Rice is a staple grain packed with nutrients and flavor.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/TAMARIND.jpg"
                            class="img-fluid w-100 rounded-top open open-related"
                            alt=""
                            class="img-fluid"
                             data-related='["img/pepper1.JPEG", "img/pepper2.jpeg", "img/pepper3.jpeg", "img/pepper4.jpg"]'
                            style="height: 200px; width: auto; object-fit: cover;"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Kerala Tamarind</h4>
                          <p style="text-align: justify;">
                            Adds a tangy twist to your dishes with sourness of sun-dried Kerala tamarind.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/ginger.jpg"
                            class="img-fluid w-100 rounded-top open open-related"
                            alt=""
                            class="img-fluid"
                             data-related='["img/pepper1.JPEG", "img/pepper2.jpeg", "img/pepper3.jpeg", "img/pepper4.jpg"]'
                            style="height: 200px; width: auto; object-fit: cover;"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Kerala Ginger</h4>
                          <p style="text-align: justify;">
                            Bold, aromatic ginger sourced from Kerala's fertile hills for rich flavor and health benefits.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-2.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Raspberries</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-5.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Grapes</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
            
            <div id="tab-2" class="tab-pane fade show p-0">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="row g-4">
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/pepper.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                            class="img-fluid"
                            style="height: 250px; width: auto"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Pepper
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Black Pepper</h4>
                          <p>
                            Spice up your meals with bold, handpicked black pepper straight from Kerala's Western Ghats.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-5.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Grapes</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-2.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Raspberries</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
            <div id="tab-3" class="tab-pane fade show p-0">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="row g-4">
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/termuric.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                            class="img-fluid"
                            style="height: 250px; width: auto"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                         Pure Termuric
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Pure Turmeric</h4>
                          <p>
                            Bright, earthy turmeric from Kerala, known for its purity, color and medicinal properties.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-1.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Oranges</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-6.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Apple</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
            <div id="tab-4" class="tab-pane fade show p-0">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="row g-4">
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/WhatsApp Image 2025-04-24 at 18.55.32_dbabc521.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                            class="img-fluid"
                            style="height: 250px; width: auto"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Kerala Coffee</h4>
                          <p>
                            Aromatic and full-bodied, this traditional Kerala coffee delivers a rich and robust brew.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-5.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Grapes</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-4.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Apricots</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
            <div id="tab-5" class="tab-pane fade show p-0">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="row g-4">
                    
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/kerala_matta_rice.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                            class="img-fluid"
                            style="height: 250px; width: auto"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>kerala Matta Rice</h4>
                          <p>
                            Nutty and wholesome, Kerala Matta Rice is a staple grain packed with nutrients and flavor.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-2.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Raspberries</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-1.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Oranges</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
            <div id="tab-6" class="tab-pane fade show p-0">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="row g-4">
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/TAMARIND.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                            class="img-fluid"
                            style="height: 250px; width: auto"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Kerala Tamarind</h4>
                          <p>
                            Adds a tangy twist to your dishes with the authentic sourness of sun-dried Kerala tamarind.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/kerala_matta_rice.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                            class="img-fluid"
                            style="height: 250px; width: auto"
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>kerala Matta Rice</h4>
                          <p>
                            Nutty and wholesome, Kerala Matta Rice is a staple grain packed with nutrients and flavor.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-2.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Raspberries</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-1.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Oranges</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
            <div id="tab-7" class="tab-pane fade show p-0">
              <div class="row g-4">
                <div class="col-lg-12">
                  <div class="row g-4">
                    <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/ginger.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                            class="img-fluid"
                            style="height: 250px; width: auto"
                          />
                        </div>
                        <!-- <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div> -->
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Kerala Ginger</h4>
                          <p>
                            Bold, aromatic ginger sourced from Kerala's fertile hills for rich flavor and health benefits
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <!-- <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            > -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/kerala_matta_rice.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                            class="img-fluid"
                            style="height: 250px; width: auto"
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>kerala Matta Rice</h4>
                          <p>
                            Nutty and wholesome, Kerala Matta Rice is a staple grain packed with nutrients and flavor.
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-2.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Raspberries</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                    <!-- <div class="col-6 col-md-6 col-lg-4 col-xl-3">
                      <div class="rounded position-relative fruite-item">
                        <div class="fruite-img">
                          <img
                            src="img/fruite-item-1.jpg"
                            class="img-fluid w-100 rounded-top"
                            alt=""
                          />
                        </div>
                        <div
                          class="text-white bg-secondary px-3 py-1 rounded position-absolute"
                          style="top: 10px; left: 10px"
                        >
                          Fruits
                        </div>
                        <div
                          class="p-4 border border-secondary border-top-0 rounded-bottom"
                        >
                          <h4>Oranges</h4>
                          <p>
                            Lorem ipsum dolor sit amet consectetur adipisicing
                            elit sed do eiusmod te incididunt
                          </p>
                          <div
                            class="d-flex justify-content-between flex-lg-wrap"
                          >
                            <p class="text-dark fs-5 fw-bold mb-0">
                              $4.99 / kg
                            </p>
                            <a
                              href="#"
                              class="btn border border-secondary rounded-pill px-3 text-primary"
                              ><i
                                class="fa fa-shopping-bag me-2 text-primary"
                              ></i>
                              Add to cart</a
                            >
                          </div>
                        </div>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal fade" id="relatedImagesModal" tabindex="-1" aria-labelledby="relatedImagesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Related Images</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container-fluid">
          <div class="row g-2" id="related-images-container"></div>
        </div>
      </div>
    </div>
  </div>
</div>
        </div>
      </div>
    </div>
    <!-- Fruits Shop End-->

    <!-- Featurs Start -->
    <!-- <div class="container-fluid service py-5">
      <div class="container py-5">
        <div class="row g-4 justify-content-center">
          <div class="col-md-6 col-lg-4">
            <a href="#">
              <div
                class="service-item bg-secondary rounded border border-secondary"
              >
                <img
                  src="img/featur-1.jpg"
                  class="img-fluid rounded-top w-100"
                  alt=""
                />
                <div class="px-4 rounded-bottom">
                  <div
                    class="service-content bg-primary text-center p-4 rounded"
                  >
                    <h5 class="text-white">Fresh Apples</h5>
                    <h3 class="mb-0">20% OFF</h3>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-md-6 col-lg-4">
            <a href="#">
              <div class="service-item bg-dark rounded border border-dark">
                <img
                  src="img/featur-2.jpg"
                  class="img-fluid rounded-top w-100"
                  alt=""
                />
                <div class="px-4 rounded-bottom">
                  <div class="service-content bg-light text-center p-4 rounded">
                    <h5 class="text-primary">Tasty Fruits</h5>
                    <h3 class="mb-0">Free delivery</h3>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <div class="col-md-6 col-lg-4">
            <a href="#">
              <div
                class="service-item bg-primary rounded border border-primary"
              >
                <img
                  src="img/featur-3.jpg"
                  class="img-fluid rounded-top w-100"
                  alt=""
                />
                <div class="px-4 rounded-bottom">
                  <div
                    class="service-content bg-secondary text-center p-4 rounded"
                  >
                    <h5 class="text-white">Exotic Vegitable</h5>
                    <h3 class="mb-0">Discount 30$</h3>
                  </div>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div> -->
    <!-- Featurs End -->

    <!-- Vesitable New Arrival Shop Start-->
    <div class="container-fluid vesitable">
      <div class="container">
        <h1 class="mb-0 text-center ">Our New Arrivals</h1>
        <div class="owl-carousel vegetable-carousel justify-content-center">
          <div
            class="border border-primary rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/kerala_matta_rice.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 250px; width: auto"
              />
            </div>
            <div
              class="text-white bg-primary px-3 py-1 rounded position-absolute"
              style="top: 10px; right: 10px"
            >
              Rice
            </div>
            <div class="p-4 rounded-bottom">
              <h4>Kerala Matta Rice</h4>
              <p style="text-align: justify;">
                Hearty and wholesome, this traditional red rice is packed with taste and nutrition.
              </p>
              <!-- <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">$4.99 / kg</p>
                <a
                  href="#"
                  class="btn border border-secondary rounded-pill px-3 text-primary"
                  ><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                  cart</a
                >
              </div> -->
            </div>
          </div>
          <div
            class="border border-primary rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/termuric1.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 250px; width: auto"
              />
            </div>
            <div
              class="text-white bg-primary px-3 py-1 rounded position-absolute"
              style="top: 10px; right: 10px"
            >
              Powder
            </div>
            <div class="p-4 rounded-bottom">
              <h4>Kerala Termuric</h4>
              <p style="text-align: justify;">
                Naturally vibrant and deeply rooted in tradition — purity you can see and taste.

              </p>
              <!-- <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">$4.99 / kg</p>
                <a
                  href="#"
                  class="btn border border-secondary rounded-pill px-3 text-primary"
                  ><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                  cart</a
                >
              </div> -->
            </div>
          </div>
          <div
            class="border border-primary rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/kerala_coffee.jpg"
                class="img-fluid w-100 rounded-top bg-light"
                alt=""
                class="img-fluid"
                style="height: 250px; width: auto"
              />
            </div>
            <div
              class="text-white bg-primary px-3 py-1 rounded position-absolute"
              style="top: 10px; right: 10px"
            >
              Powder
            </div>
            <div class="p-4 rounded-bottom">
              <h4>Kerala Powder</h4>
              <p style="text-align: justify;">
                Rich, smooth, and soul-soothing — a true taste of the highland brews.
              </p>
              <!-- <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">$7.99 / kg</p>
                <a
                  href="#"
                  class="btn border border-secondary rounded-pill px-3 text-primary"
                  ><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                  cart</a
                >
              </div> -->
            </div>
          </div>
          <div
            class="border border-primary rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/TAMARIND.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 250px; width: auto"
              />
            </div>
            <div
              class="text-white bg-primary px-3 py-1 rounded position-absolute"
              style="top: 10px; right: 10px"
            >
              Fruits
            </div>
            <div class="p-4 rounded-bottom">
              <h4>Kerala Tamarind</h4>
              <p style="text-align: justify;">
                Sun-dried and bursting with tang, it's the secret to authentic South Indian flavor.
              </p>
              <!-- <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">$7.99 / kg</p>
                <a
                  href="#"
                  class="btn border border-secondary rounded-pill px-3 text-primary"
                  ><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                  cart</a
                >
              </div> -->
            </div>
          </div>
          <div
            class="border border-primary rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/pepper.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 250px; width: auto"
              />
            </div>
            <div
              class="text-white bg-primary px-3 py-1 rounded position-absolute"
              style="top: 10px; right: 10px"
            >
              Species
            </div>
            <div class="p-4 rounded-bottom">
              <h4>Black Pepper</h4>
              <p style="text-align: justify;">
                Elevate your dishes with the bold, punchy flavor of Kerala’s finest black gold.
              </p>
              <!-- <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">$7.99 / kg</p>
                <a
                  href="#"
                  class="btn border border-secondary rounded-pill px-3 text-primary"
                  ><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                  cart</a
                >
              </div> -->
            </div>
          </div>
          <div
            class="border border-primary rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/ginger (1).jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 250px; width: auto"
              />
            </div>
            <div
              class="text-white bg-primary px-3 py-1 rounded position-absolute"
              style="top: 10px; right: 10px"
            >
              Species
            </div>
            <div class="p-4 rounded-bottom">
              <h4>Kerala Ginger</h4>
              <p style="text-align: justify;">
                Spicy, earthy, and bold — perfect for tea, cooking, or a healthy kick.
              </p>
              <!-- <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">$7.99 / kg</p>
                <a
                  href="#"
                  class="btn border border-secondary rounded-pill px-3 text-primary"
                  ><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                  cart</a
                >
              </div> -->
            </div>
          </div>
          <!-- <div
            class="border border-primary rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/vegetable-item-5.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
              />
            </div>
            <div
              class="text-white bg-primary px-3 py-1 rounded position-absolute"
              style="top: 10px; right: 10px"
            >
              Vegetable
            </div>
            <div class="p-4 rounded-bottom">
              <h4>Potatoes</h4>
              <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                eiusmod te incididunt
              </p>
              <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">$7.99 / kg</p>
                <a
                  href="#"
                  class="btn border border-secondary rounded-pill px-3 text-primary"
                  ><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                  cart</a
                >
              </div>
            </div>
          </div> -->
          <!-- <div
            class="border border-primary rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/vegetable-item-6.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
              />
            </div>
            <div
              class="text-white bg-primary px-3 py-1 rounded position-absolute"
              style="top: 10px; right: 10px"
            >
              Vegetable
            </div>
            <div class="p-4 rounded-bottom">
              <h4>Parsely</h4>
              <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit sed do
                eiusmod te incididunt
              </p>
              <div class="d-flex justify-content-between flex-lg-wrap">
                <p class="text-dark fs-5 fw-bold mb-0">$7.99 / kg</p>
                <a
                  href="#"
                  class="btn border border-secondary rounded-pill px-3 text-primary"
                  ><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to
                  cart</a
                >
              </div>
            </div>
          </div> -->
        </div>
      </div>
    </div>
    <!-- Vesitable Shop End -->

    <!-- Banner Section Start-->
    <!-- <div class="container-fluid banner bg-secondary my-5">
      <div class="container py-5">
        <div class="row g-4 align-items-center">
          <div class="col-lg-6">
            <div class="py-4">
              <h1 class="display-3 text-white">Fresh Exotic Fruits</h1>
              <p class="fw-normal display-3 text-dark mb-4">in Our Store</p>
              <p class="mb-4 text-dark">
                The generated Lorem Ipsum is therefore always free from
                repetition injected humour, or non-characteristic words etc.
              </p>
              <a
                href="#"
                class="banner-btn btn border-2 border-white rounded-pill text-dark py-3 px-5"
                >BUY</a
              >
            </div>
          </div>
          <div class="col-lg-6">
            <div class="position-relative">
              <img
                src="img/baner-1.png"
                class="img-fluid w-100 rounded"
                alt=""
              />
              <div
                class="d-flex align-items-center justify-content-center bg-white rounded-circle position-absolute"
                style="width: 140px; height: 140px; top: 0; left: 0"
              >
                <h1 style="font-size: 100px">1</h1>
                <div class="d-flex flex-column">
                  <span class="h2 mb-0">50$</span>
                  <span class="h4 text-muted mb-0">kg</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> -->
    <!-- Banner Section End -->

    <!-- Our Gallery Start -->
    <div class="container-fluid vesitable py-2">
      <div class="container py-7">
        <h1 class="mb-0 text-orange text-center">Our Gallery</h1>
        <div class="owl-carousel vegetable-carousel justify-content-center">
          <div
            class="border border-warning rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/pepper.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 300px; width: auto"
              />
            </div>
            <!-- <div class="p-4 rounded-bottom">
              <h4 class="text-orange">Black Pepper</h4>
            </div> -->
          </div>

          <div
            class="border border-warning rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/kerala_matta_rice.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 300px; width: auto"
              />
            </div>
            <!-- <div class="p-4 rounded-bottom">
              <h4 class="text-orange">kerala_matta_rice</h4>
            </div> -->
          </div>

          <div
            class="border border-warning rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/termuric1.jpg"
                class="img-fluid w-100 rounded-top bg-light"
                alt=""
                class="img-fluid"
                style="height: 300px; width: auto"
              />
            </div>
            <!-- <div class="p-4 rounded-bottom">
              <h4 class="text-orange">Kerala Tamarind</h4>
            </div> -->
          </div>

          <div
            class="border border-warning rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/ginger (1).jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 300px; width: auto"
              />
            </div>
            <!-- <div class="p-4 rounded-bottom">
              <h4 class="text-orange">Kerala Ginger</h4>
            </div> -->
          </div>

          <div
            class="border border-warning rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/kerala_coffee.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 300px; width: auto"
              />
            </div>
            <!-- <div class="p-4 rounded-bottom">
              <h4 class="text-orange">Kerala Coffee</h4>
            </div> -->
          </div>

          <!-- <div
            class="border border-warning rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/vegetable-item-6.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
                class="img-fluid"
                style="height: 250px; width: auto"
              />
            </div>
            <div class="p-4 rounded-bottom">
              <h4 class="text-orange">Parsely</h4>
            </div>
          </div> -->

          <!-- <div
            class="border border-warning rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/vegetable-item-5.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
              />
            </div>
            <div class="p-4 rounded-bottom">
              <h4 class="text-orange">Potatoes</h4>
            </div>
          </div> -->

          <!-- <div
            class="border border-warning rounded position-relative vesitable-item"
          >
            <div class="vesitable-img">
              <img
                src="img/vegetable-item-6.jpg"
                class="img-fluid w-100 rounded-top"
                alt=""
              />
            </div>
            <div class="p-4 rounded-bottom">
              <h4 class="text-orange">Parsely</h4>
            </div>
          </div> -->
        </div>
      </div>
    </div>
    <!-- Bestsaler Product End -->

    <!-- Fact Start -->
    <!-- <div class="container-fluid py-5">
      <div class="container">
        <div class="bg-light p-5 rounded">
          <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-6 col-xl-3">
              <div class="counter bg-white rounded p-5">
                <i class="fa fa-users text-secondary"></i>
                <h4>satisfied customers</h4>
                <h1>1963</h1>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
              <div class="counter bg-white rounded p-5">
                <i class="fa fa-users text-secondary"></i>
                <h4>quality of service</h4>
                <h1>99%</h1>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
              <div class="counter bg-white rounded p-5">
                <i class="fa fa-users text-secondary"></i>
                <h4>quality certificates</h4>
                <h1>33</h1>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3">
              <div class="counter bg-white rounded p-5">
                <i class="fa fa-users text-secondary"></i>
                <h4>Available Products</h4>
                <h1>789</h1>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> -->
    <!-- Fact Start -->

    <!-- Tastimonial Start -->
    <div class="container-fluid testimonial py-1">
      <div class="container py-1">
        <div class="testimonial-header text-center">
          <h4 class="text-primary">Our Testimonial</h4>
          <h1 class="display-5 mb-5 text-dark">Our Client Saying!</h1>
        </div>
        <div class="owl-carousel testimonial-carousel">
          <div class="testimonial-item img-border-radius bg-light rounded p-4">
            <div class="position-relative">
              <i
                class="fa fa-quote-right fa-2x text-secondary position-absolute"
                style="bottom: 30px; right: 0"
              ></i>
              <div class="mb-4 pb-4 border-bottom border-secondary">
                <p class="mb-0">
                  “Rich and smooth — reminds me of my childhood back in Kerala.”
                </p>
              </div>
              <div class="d-flex align-items-center flex-nowrap">
                <!-- <div class="bg-secondary rounded">
                  <img
                    src="img/testimonial-1.jpg"
                    class="img-fluid rounded"
                    style="width: 100px; height: 100px"
                    alt=""
                  />
                </div> -->
                <div class="ms-4 d-block">
                  <h4 class="text-dark">Siva</h4>
                  <p class="m-0 pb-3">Profession</p>
                  <!-- <div class="d-flex pe-5">
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star"></i>
                  </div> -->
                </div>
              </div>
            </div>
          </div>
          <div class="testimonial-item img-border-radius bg-light rounded p-4">
            <div class="position-relative">
              <i
                class="fa fa-quote-right fa-2x text-secondary position-absolute"
                style="bottom: 30px; right: 0"
              ></i>
              <div class="mb-4 pb-4 border-bottom border-secondary">
                <p class="mb-0">
                  “Absolutely love the authentic tang! Takes my sambar to the next level.”
                </p>
              </div>
              <div class="d-flex align-items-center flex-nowrap">
                <!-- <div class="bg-secondary rounded">
                  <img
                    src="img/testimonial-1.jpg"
                    class="img-fluid rounded"
                    style="width: 100px; height: 100px"
                    alt=""
                  />
                </div> -->
                <div class="ms-4 d-block">
                  <h4 class="text-dark">Mani</h4>
                  <p class="m-0 pb-3">Profession</p>
                  <!-- <div class="d-flex pe-5">
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                  </div> -->
                </div>
              </div>
            </div>
          </div>
          <div class="testimonial-item img-border-radius bg-light rounded p-4">
            <div class="position-relative">
              <i
                class="fa fa-quote-right fa-2x text-secondary position-absolute"
                style="bottom: 30px; right: 0"
              ></i>
              <div class="mb-4 pb-4 border-bottom border-secondary">
                <p class="mb-0">
                  “The color and aroma are unreal.”
                </p>
              </div>
              <div class="d-flex align-items-center flex-nowrap">
                <!-- <div class="bg-secondary rounded">
                  <img
                    src="img/testimonial-1.jpg"
                    class="img-fluid rounded"
                    style="width: 100px; height: 100px"
                    alt=""
                  />
                </div> -->
                <div class="ms-4 d-block">
                  <h4 class="text-dark">Vikram</h4>
                  <p class="m-0 pb-3">Profession</p>
                  <!-- <div class="d-flex pe-5">
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                    <i class="fas fa-star text-primary"></i>
                  </div> -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Tastimonial End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
      <div class="container py-1">
        <div
          class="pb-4 mb-4"
          style="border-bottom: 1px solid rgba(226, 175, 24, 0.5)"
        >
          <div class="row g-4">
            <div class="col-lg-3">
              <a href="#">
                <a class="navbar-brand" href="index.html">
                  <img src="img/logoww.jpg" alt="WestWynad-Species" height="150" width="250" style="border-radius: 20px;" >
                </a>
                <p class="text-secondary mb-0 py-2 ">Fresh products</p>
              </a>
            </div>
            <div class="col-lg-6">
              <div class="position-relative mx-auto">
                <input
                  class="form-control border-0 w-100 py-3 px-4 rounded-pill"
                  type="number"
                  placeholder="Your Email"
                />
                <button
                  type="submit"
                  class="btn btn-primary border-0 border-secondary py-3 px-4 position-absolute rounded-pill text-white"
                  style="top: 0; right: 0"
                >
                  Subscribe Now
                </button>
              </div>
            </div>
            <div class="col-lg-3">
              <div class="d-flex justify-content-end pt-3">
                <a
                  class="btn btn-outline-secondary me-2 btn-md-square rounded-circle"
                  href=""
                  ><i class="fab fa-twitter"></i
                ></a>
                <a
                  class="btn btn-outline-secondary me-2 btn-md-square rounded-circle"
                  href=""
                  ><i class="fab fa-facebook-f"></i
                ></a>
                <a
                  class="btn btn-outline-secondary me-2 btn-md-square rounded-circle"
                  href=""
                  ><i class="fab fa-youtube"></i
                ></a>
                <a
                  class="btn btn-outline-secondary btn-md-square rounded-circle"
                  href=""
                  ><i class="fab fa-linkedin-in"></i
                ></a>
              </div>
            </div>
          </div>
        </div>
        <div class="row g-5 justify-content-center justify-content-between">
          <div class="col-lg-3 col-md-6">
            <div class="footer-item">
              <h4 class="text-light mb-3">Why People Like us!</h4>
              <p class="mb-4">
                typesetting, remaining essentially unchanged. It was popularised
                in the 1960s with the like Aldus PageMaker including of Lorem
                Ipsum.
              </p>
              <a
                href=""
                class="btn border-secondary py-2 px-4 rounded-pill text-primary"
                >Read More</a
              >
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="d-flex flex-column text-start footer-item">
              <h4 class="text-light mb-3">Shop Info</h4>
              <a class="btn-link" href="">About Us</a>
              <a class="btn-link" href="">Contact Us</a>
              <a class="btn-link" href="">Privacy Policy</a>
              <a class="btn-link" href="">Terms & Condition</a>
              <a class="btn-link" href="">Return Policy</a>
              <a class="btn-link" href="">FAQs & Help</a>
            </div>
          </div>
          <!-- <div class="col-lg-3 col-md-6">
            <div class="d-flex flex-column text-start footer-item">
              <h4 class="text-light mb-3">Account</h4>
              <a class="btn-link" href="">My Account</a>
              <a class="btn-link" href="">Shop details</a>
              <a class="btn-link" href="">Shopping Cart</a>
              <a class="btn-link" href="">Wishlist</a>
              <a class="btn-link" href="">Order History</a>
              <a class="btn-link" href="">International Orders</a>
            </div>
          </div> -->
          <div class="col-lg-3 col-md-6">
            <div class="footer-item">
              <h4 class="text-light mb-3">Contact</h4>
              <p>Address: 1429 Netus Rd, NY 48247</p>
              <p>Email: Example@gmail.com</p>
              <p>Phone: +0123 4567 8910</p>
              <!-- <p>Payment Accepted</p> -->
              <!-- <img src="img/payment.png" class="img-fluid" alt="" /> -->
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid copyright bg-dark py-4">
      <div class="container">
        <div class="row">
          <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
            <span class="text-light"
              ><a href="#"
                ><i class="fas fa-copyright text-light me-2"></i>Your Site
                Name</a
              >, All right reserved.</span
            >
          </div>
          <div class="col-md-6 my-auto text-center text-md-end text-white">
            <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
            <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
            <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
            Designed By
            <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a>
            Distributed By
            <a class="border-bottom" href="https://themewagon.com"
              >ThemeWagon</a
            >
          </div>
        </div>
      </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a
      href="#"
      class="btn btn-primary border-3 border-primary rounded-circle back-to-top"
      ><i class="fa fa-arrow-up"></i
    ></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    <script>
  document.querySelectorAll('.open-related').forEach(img => {
    img.addEventListener('click', () => {
      const relatedImages = JSON.parse(img.getAttribute('data-related') || '[]');
      const container = document.getElementById('related-images-container');
      container.innerHTML = '';

      relatedImages.forEach(src => {
        const col = document.createElement('div');
        col.className = 'col-6 col-md-3';
        col.innerHTML = `<img src="${src}" class="img-fluid w-100 rounded" alt="Related">`;
        container.appendChild(col);
      });

      const modal = new bootstrap.Modal(document.getElementById('relatedImagesModal'));
      modal.show();
    });
  });
</script>
  </body>
</html>
