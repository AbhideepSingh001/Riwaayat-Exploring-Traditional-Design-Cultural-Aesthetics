<?php include 'include/header.php'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    .list {
        display: flex;
        flex-wrap: wrap;
        /* responsive */
        gap: 10px;
        justify-content: center;
        transform-style: preserve-3d;
        transform: perspective(1000px);
    }

    .item {
        width: 120px;
        height: 150px;
    }

    .item img {
        width: 100%;
        height: 100%;
        border-radius: 5px;
        object-fit: cover;
    }

    .list .item {
        transition: 0.5s;
    }

    .list .item:hover {
        filter: brightness(1);
        transform: translateZ(150px);
        cursor: pointer;
    }

    .list .item:hover+* {
        filter: brightness(0.6);
        transform: translateZ(150px) rotateY(40deg);
    }

    .list .item:hover+*+* {
        filter: brightness(0.4);
        transform: translateZ(110px) rotateY(30deg);
    }

    .list .item:hover+*+*+* {
        filter: brightness(0.2);
        transform: translateZ(50px) rotateY(35deg);
    }

    .list .item:has(+ *:hover) {
        filter: brightness(0.6);
        transform: translateZ(150px) rotateY(-40deg);
    }

    .list .item:has(+ * + *:hover) {
        filter: brightness(0.4);
        transform: translateZ(110px) rotateY(-30deg);
    }

    .list .item:has(+ * + * + *:hover) {
        filter: brightness(0.2);
        transform: translateZ(50px) rotateY(-30deg);
    }

    .heading {
        color: #b89232;
    }

    .heading h1 {
        font-size: clamp(28px, 5vw, 52px);
        /* responsive font */
        letter-spacing: 2px;
    }

    #offerchoosevision {
        background-color: #fffaf5;
    }

    #offerchoosevision h2 {
        color: #b89232;
    }

    ul li::marker {
        color: #b89232;
    }

    #about-image {
        height: 400px;
        border-radius: 10px;
        border: 3px solid #b89232;
        margin-left: 50px;
}
.textcontent{
    display: flex;
}
</style>

<?php include 'include/nav.php'; ?>

<div class="container">
    <section>
        <div class="heading text-center pt-5">
            <h1 class="fw-bolder">ABOUT RIWAAYAT</h1>
        </div>

        <!-- RESPONSIVE ROW -->
        <div class="aboutcontainer">
            <div class="row align-items-center pt-4">
            <div class="col-lg-7 col-md-12">
                <p class="fs-5 pt-3" style="font-family: plain light;">“ <span style="color: #6d213c; font-weight: 600">RIWAAYAT</span> (Traditional Elegance) is a platform centered around Rajputi Poshak, focusing on
                    traditional attire designed for different occasions, cultural practices, and regional customs. The
                    platform organizes poshak collections based on specific use cases such as weddings, festive
                    occasions, traditional rituals, and cultural events. This structured approach helps users easily
                    understand which style is suitable for a particular occasion. <span style="color: #6d213c; font-weight: 600">RIWAAYAT</span> offers a curated range of
                    poshak collections, including both mid-range and premium options, allowing users to explore
                    choices based on their preferences and requirements. The primary goal is to simplify the
                    understanding of traditional wear by presenting designs, styles, and their relevance in a clear and
                    organized way. It helps users make informed decisions while staying connected to cultural
                    traditions.”</p>
            </div>

            <div class="col-lg-5 col-md-12 mt-3 mt-lg-0">
                <img src="../images/img1.webp" class="img-fluid" alt="" id="about-image">
            </div>
        </div>
        </div>
    </section>
</div>

<!-- OFFER SECTION -->
<section class="pt-5">
    <div class="container-fluid p-4" id="offerchoosevision">
        <div class="container textcontent">

            <div class="col-md-4 mb-4">
                <h2>What We offer</h2>
                <ul>
                    <li>Occasion-Based Collections</li>
                    <li>Clear Presentation of Styles</li>
                    <li>Mid-range to Premium</li>
                    <li>Cultural relevance Information</li>
                    <li>Easy Navigation</li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h2>Why Choose Riwaayat</h2>
                <ul>
                    <li>Focused on Rajputi Posahak</li>
                    <li>Structured Content</li>
                    <li>Cultural Relevence</li>
                    <li>Practical Guidance</li>
                    <li>Balanced Collection Range</li>
                </ul>
            </div>

            <div class="col-md-4">
                <h2>Vision Of Riwaayat</h2>
                <p>
                    <span style="color: #6d213c; font-weight: 600">RIWAAYAT</span>
                    aims to expand and improve <br>content presentation while <br>maintaining cultural authenticity.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- GALLERY -->
<section>
    <div class="container pt-5">
        <h2 style="color: #b89232">Founder and Developer</h2>

        <p>
            <span style="color: #6d213c; font-weight: 600">RIWAAYAT</span>
            is Developed & Managed by
            <span style="color: #6d213c; font-weight: 600"> Tanisha Sankhla</span> &
            <span style="color: #6d213c; font-weight: 600"> Abhideep Singh</span>
        </p>

        <div class="list pt-3 pb-5">
            <div class="item"><img src="../images/img5.webp"></div>
            <div class="item"><img src="../images/img6.webp"></div>
            <div class="item"><img src="../images/img7.webp"></div>
            <div class="item"><img src="../images/img3.webp"></div>
            <div class="item"><img src="../images/img1.webp"></div>
            <div class="item"><img src="../images/img4.webp"></div>
            <div class="item"><img src="../images/img2.webp"></div>
            <div class="item"><img src="../images/img8.webp"></div>
            <div class="item"><img src="../images/img9.webp"></div>
            <div class="item"><img src="../images/img10.webp"></div>
        </div>
    </div>
</section>

<footer>
    <?php include 'include/footer.php' ?>
</footer>