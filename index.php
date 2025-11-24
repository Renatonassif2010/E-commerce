<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MegaMart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
      crossorigin="anonymous"
    />

    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <header>
      <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid">
          <a class="navbar-brand text-primary fw-bold fs-3" href="#"
            >MegaMart</a
          >

          <div class="d-flex align-items-center me-3">
            <i class="fas fa-map-marker-alt text-success me-1"></i>
            <small class="text-muted">Deliver to **425651**</small>
          </div>

          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <form class="d-flex mx-auto col-lg-6 col-12 my-2 my-lg-0">
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0"
                  ><i class="fas fa-search text-muted"></i
                ></span>
                <input
                  class="form-control border-start-0"
                  type="search"
                  placeholder="Search essentials, groceries and more..."
                  aria-label="Search"
                />
              </div>
            </form>
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 g-3">
              <li class="nav-item">
                <a class="nav-link" href="#"
                  ><i class="fas fa-box me-1"></i> Track your order</a
                >
              </li>

              <?php if (!isset($_SESSION["user_id"])): ?>

    <!-- Usuário NÃO logado -->
    <li class="nav-item">
      <a class="nav-link" href="html/login.html">
        <i class="fas fa-user me-1"></i> Sign Up/Sign in
      </a>
    </li>

<?php else: ?>

    <!-- Usuário logado: mostrar ícone -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle d-flex align-items-center" 
         href="#" role="button" data-bs-toggle="dropdown">

        <i class="fas fa-user-circle fa-lg me-1"></i>
        <span><?php echo $_SESSION["user_name"]; ?></span>

      </a>

      <ul class="dropdown-menu dropdown-menu-end">
        <li>
          <a class="dropdown-item" href="php/logout.php">
            <i class="fas fa-sign-out-alt me-2 text-danger"></i> Logout
          </a>
        </li>
      </ul>
    </li>

<?php endif; ?>


              <!--
                <li class="nav-item client">
                  <div class="dropdown">
                    <button
                      class="btn dropdown-toggle"
                      type="button"
                      data-bs-toggle="dropdown"
                      aria-expanded="false"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        height="24px"
                        viewBox="0 -960 960 960"
                        width="24px"
                        fill="#000"
                      >
                        <path
                          d="M234-276q51-39 114-61.5T480-360q69 0 132 22.5T726-276q35-41 54.5-93T800-480q0-133-93.5-226.5T480-800q-133 0-226.5 93.5T160-480q0 59 19.5 111t54.5 93Zm246-164q-59 0-99.5-40.5T340-580q0-59 40.5-99.5T480-720q59 0 99.5 40.5T620-580q0 59-40.5 99.5T480-440Zm0 360q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q53 0 100-15.5t86-44.5q-39-29-86-44.5T480-280q-53 0-100 15.5T294-220q39 29 86 44.5T480-160Zm0-360q26 0 43-17t17-43q0-26-17-43t-43-17q-26 0-43 17t-17 43q0 26 17 43t43 17Zm0-60Zm0 360Z"
                        />
                      </svg>
                      [userName]
                    </button>
                    <ul class="dropdown-menu">
                      <li class="dropdown-item d-flex align-items-center">
                        <a class="link-dark text-decoration-none">
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            height="24px"
                            viewBox="0 -960 960 960"
                            width="24px"
                            fill="red"
                          >
                            <path
                              d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"
                            />
                          </svg>
                          Exit
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>
              -->

              <li class="nav-item">
                <a class="nav-link" href="#"
                  ><i class="fas fa-shopping-cart me-1"></i> Cart</a
                >
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-1">
      <div class="nav-sections container-fluid">
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNavSub"
          aria-controls="navbarNavSub"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavSub">
          <ul class="navbar-nav w-100 justify-content-between">
            <li class="nav-item">
              <a class="nav-link fw-bold" href="#">Groceries</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Premium Fruits</a>
            </li>
            <li class="nav-item dropdown">
              <a
                class="nav-link dropdown-toggle"
                href="#"
                role="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                Home & Kitchen
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="#">Fashion</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Electronics</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Beauty</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Home Improvement</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Sports, Toys & Luggage</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">All Offers</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container-fluid my-4">
      <div>
        <div class="mb-4">
          <div
            id="carouselExampleDark"
            class="carousel carousel-light slide bg-dark"
            data-bs-ride="carousel"
            style="min-height: 400px; border-radius: 8px"
          >
            <div class="carousel-indicators">
              <button
                type="button"
                data-bs-target="#carouselExampleDark"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
                aria-label="Slide 1"
              ></button>
              <button
                type="button"
                data-bs-target="#carouselExampleDark"
                data-bs-slide-to="1"
                aria-label="Slide 2"
              ></button>
              <button
                type="button"
                data-bs-target="#carouselExampleDark"
                data-bs-slide-to="2"
                aria-label="Slide 3"
              ></button>
            </div>

            <div class="carousel-inner">
              <div class="carousel-item active" data-bs-interval="5000">
                <img
                  src="images/air-pods.png"
                  class="d-block w-100 carousel-img"
                  alt="Air-pods"
                />
                <div class="carousel-caption d-none d-md-block">
                  <h5>Air-pods</h5>
                </div>
              </div>

              <div class="carousel-item" data-bs-interval="5000">
                <img
                  src="images/apple-watch.png"
                  class="d-block w-100 carousel-img"
                  alt="Apple-watch"
                />
                <div class="carousel-caption d-none d-md-block">
                  <h5>Apple-watch</h5>
                </div>
              </div>
              <div class="carousel-item" data-bs-interval="5000">
                <img
                  src="images/vision-pro.png"
                  class="d-block w-100 carousel-img"
                  alt="Vision-pro"
                />
                <div class="carousel-caption d-none d-md-block">
                  <h5>Vision-pro</h5>
                </div>
              </div>
            </div>
            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#carouselExampleDark"
              data-bs-slide="prev"
            >
              <span
                class="carousel-control-prev-icon"
                aria-hidden="true"
              ></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#carouselExampleDark"
              data-bs-slide="next"
            >
              <span
                class="carousel-control-next-icon"
                aria-hidden="true"
              ></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>

        <h3 class="mb-3">
          Grab the best deal on **Smartphones**
          <a href="#" class="float-end fs-6 text-primary text-decoration-none"
            >View All <i class="fas fa-chevron-right fa-sm"></i
          ></a>
        </h3>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 mb-5">
          <div class="col">
            <div class="card product-card shadow-sm position-relative p-2">
              <a href="#" class="text-decoration-none text-dark">
                <span class="discount-badge">20% OFF</span>
                <img
                  src="images/monitor.png"
                  class="card-img-top mx-auto mt-2"
                  alt="Monitor 4k"
                />
                <div class="card-body p-2">
                  <p class="card-text mb-1 small text-truncate">Monitor 4k</p>
                  <p class="mb-0"><span class="price-old">₹79900</span></p>
                  <p class="mb-1"><span class="price-new">₹63920</span></p>
                  <small class="text-success fw-bold">Save - ₹15980</small>
                </div>
              </a>
            </div>
          </div>
          <div class="col">
            <div class="card product-card shadow-sm position-relative p-2">
              <a href="#" class="text-decoration-none text-dark">
                <span class="discount-badge">20% OFF</span>
                <img
                  src="images/ipad(1).png"
                  class="card-img-top mx-auto mt-2"
                  alt="Ipad"
                />
                <div class="card-body p-2">
                  <p class="card-text mb-1 small text-truncate">Ipad Pro</p>
                  <p class="mb-0"><span class="price-old">₹79900</span></p>
                  <p class="mb-1"><span class="price-new">₹63920</span></p>
                  <small class="text-success fw-bold">Save - ₹15980</small>
                </div>
              </a>
            </div>
          </div>
          <div class="col">
            <div class="card product-card shadow-sm position-relative p-2">
              <a href="#" class="text-decoration-none text-dark">
                <span class="discount-badge">30% OFF</span>
                <img
                  src="images/Ipad(1).png"
                  class="card-img-top mx-auto mt-2"
                  alt="Galaxy M33"
                />
                <div class="card-body p-2">
                  <p class="card-text mb-1 small text-truncate">
                    Galaxy M33 (8GB | 128 GB |...
                  </p>
                  <p class="mb-0"><span class="price-old">₹24999</span></p>
                  <p class="mb-1"><span class="price-new">₹16999</span></p>
                  <small class="text-success fw-bold">Save - ₹8000</small>
                </div>
              </a>
            </div>
          </div>
          <div class="col">
            <div class="card product-card shadow-sm position-relative p-2">
              <a href="#" class="text-decoration-none text-dark">
                <span class="discount-badge">20% OFF</span>
                <img
                  src="images/Ipad.png"
                  class="card-img-top mx-auto mt-2"
                  alt="Ipad Air"
                />
                <div class="card-body p-2">
                  <p class="card-text mb-1 small text-truncate">Ipad Air</p>
                  <p class="mb-0"><span class="price-old">₹79900</span></p>
                  <p class="mb-1"><span class="price-new">₹63920</span></p>
                  <small class="text-success fw-bold">Save - ₹15980</small>
                </div>
              </a>
            </div>
          </div>
          <div class="col">
            <div class="card product-card shadow-sm position-relative p-2">
              <a href="#" class="text-decoration-none text-dark">
                <span class="discount-badge">20% OFF</span>
                <img
                  src="images/monitor.png"
                  class="card-img-top mx-auto mt-2"
                  alt="Monitor UltraWide"
                />
                <div class="card-body p-2">
                  <p class="card-text mb-1 small text-truncate">
                    Monitor UltraWide
                  </p>
                  <p class="mb-0"><span class="price-old">₹79900</span></p>
                  <p class="mb-1"><span class="price-new">₹63920</span></p>
                  <small class="text-success fw-bold">Save - ₹15980</small>
                </div>
              </a>
            </div>
          </div>
          <div class="col">
            <div class="card product-card shadow-sm position-relative p-2">
              <a href="#" class="text-decoration-none text-dark">
                <span class="discount-badge">20% OFF</span>
                <img
                  src="images/monitor.png"
                  class="card-img-top mx-auto mt-2"
                  alt="Monitor Curvo"
                />
                <div class="card-body p-2">
                  <p class="card-text mb-1 small text-truncate">
                    Monitor Curvo
                  </p>
                  <p class="mb-0"><span class="price-old">₹79900</span></p>
                  <p class="mb-1"><span class="price-new">₹63920</span></p>
                  <small class="text-success fw-bold">Save - ₹15980</small>
                </div>
              </a>
            </div>
          </div>
        </div>

        <h3 class="mb-3">
          Shop From **Top Categories**
          <a href="#" class="float-end fs-6 text-primary text-decoration-none"
            >View All <i class="fas fa-chevron-right fa-sm"></i
          ></a>
        </h3>
        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-7 g-3 mb-5">
          <div class="col">
            <a href="#" class="d-block text-decoration-none text-dark">
              <div class="card category-card shadow-sm">
                <img
                  src="images/Iphone_16.png"
                  alt="Mobile"
                  class="mx-auto d-block"
                />
                <p class="mb-0 small fw-bold">Mobile</p>
              </div>
            </a>
          </div>

          <div class="col">
            <a href="#" class="d-block text-decoration-none text-dark">
              <div class="card category-card shadow-sm">
                <img
                  src="images/monitor.png"
                  alt="Electronics"
                  class="mx-auto d-block"
                />
                <p class="mb-0 small fw-bold">Electronics</p>
              </div>
            </a>
          </div>

          <div class="col">
            <a href="#" class="d-block text-decoration-none text-dark">
              <div class="card category-card shadow-sm">
                <img
                  src="images/apple-watch.png"
                  alt="Watches"
                  class="mx-auto d-block"
                />
                <p class="mb-0 small fw-bold">Watches</p>
              </div>
            </a>
          </div>
          <div class="col">
            <a href="#" class="d-block text-decoration-none text-dark">
              <div class="card category-card shadow-sm">
                <img
                  src="images/monitor.png"
                  alt="Electronics"
                  class="mx-auto d-block"
                />
                <p class="mb-0 small fw-bold">Electronics</p>
              </div>
            </a>
          </div>
        </div>

        <h3 class="mb-3">
          Top **Electronics Brands**
          <a href="#" class="float-end fs-6 text-primary text-decoration-none"
            >View All <i class="fas fa-chevron-right fa-sm"></i
          ></a>
        </h3>
        <div class="electronics row row-cols-1 row-cols-md-3 g-3 mb-5">
          <div class="col">
            <div
              class="card brand-card shadow-sm text-start p-3"
              style="height: 200px"
            >
              <div>
                <img src="images/apple.png" alt="Realme Logo" class="mb-2" />
                <h5 class="card-title mb-1">REALME</h5>
                <p class="card-text small">UP TO 80% OFF</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div
              class="card brand-card shadow-sm text-start p-3"
              style="height: 200px"
            >
              <div>
                <img src="images/Realme.png" alt="Realme Logo" class="mb-2" />
                <h5 class="card-title mb-1">REALME</h5>
                <p class="card-text small">UP TO 80% OFF</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div
              class="card brand-card shadow-sm text-start p-3"
              style="height: 200px"
            >
              <div>
                <img src="images/Xiaomi.png" alt="Xiaomi Logo" class="mb-2" />
                <h5 class="card-title mb-1">XIAOMI</h5>
                <p class="card-text small">UP TO 80% OFF</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="footer-custom">
      <div class="container">
        <div class="row">
          <div class="col-md-4 mb-4">
            <h2 class="fw-bold mb-3">MegaMart</h2>
            <h5 class="mb-3">Contact Us</h5>
            <p class="mb-1">
              <i class="fab fa-whatsapp me-2"></i> WhatsApp:
              <span class="fw-bold">+1 202-918-2132</span>
            </p>
            <p class="mb-3">
              <i class="fas fa-phone me-2"></i> Call Us:
              <span class="fw-bold">+1 202-918-2132</span>
            </p>

            <h5 class="mb-3">Download App</h5>
            <div class="d-flex"></div>
          </div>

          <div class="col-md-4 mb-4">
            <h5 class="mb-3">Most Popular Categories</h5>
            <ul class="list-unstyled">
              <li><a href="#">- Staples</a></li>
              <li><a href="#">- Beverages</a></li>
              <li><a href="#">- Personal Care</a></li>
              <li><a href="#">- Home Care</a></li>
              <li><a href="#">- Baby Care</a></li>
              <li><a href="#">- Vegetables & Fruits</a></li>
              <li><a href="#">- Snacks & Foods</a></li>
              <li><a href="#">- Dairy & Bakery</a></li>
            </ul>
          </div>

          <div class="col-md-4 mb-4">
            <h5 class="mb-3">Customer Services</h5>
            <ul class="list-unstyled">
              <li><a href="#">- About Us</a></li>
              <li><a href="#">- Terms & Conditions</a></li>
              <li><a href="#">- FAQ</a></li>
              <li><a href="#">- Privacy Policy</a></li>
              <li><a href="#">- E-waste Policy</a></li>
              <li><a href="#">- Cancellation & Return Policy</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="footer-bottom text-center">
        <div class="container">
          © 2022. All rights reserved. Reliance Retail Ltd.
        </div>
      </div>
    </footer>

    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
