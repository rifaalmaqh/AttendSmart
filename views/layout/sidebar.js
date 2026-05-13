document.addEventListener("DOMContentLoaded", function(){

    const toggle = document.getElementById("toggleSidebar");
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("sidebarOverlay");
    const main = document.querySelector(".main-content");

    function openSidebar(){

        sidebar.classList.add("show");

        if(overlay){
            overlay.classList.add("active");
        }

        document.body.classList.add("sidebar-open");
    }

    function closeSidebar(){

        sidebar.classList.remove("show");

        if(overlay){
            overlay.classList.remove("active");
        }

        document.body.classList.remove("sidebar-open");
    }

    if(toggle){

        toggle.addEventListener("click", function(){

            // MOBILE
            if(window.innerWidth <= 768){

                sidebar.classList.contains("show")
                ? closeSidebar()
                : openSidebar();

            }else{

                // DESKTOP
                sidebar.classList.toggle("close");

                if(main){
                    main.classList.toggle("full");
                }

            }

        });

    }

    if(overlay){
        overlay.addEventListener("click", closeSidebar);
    }

});