document.addEventListener("DOMContentLoaded", function() {
    var fileTypeSelect = document.getElementById("fileTypeSelect");
    if (fileTypeSelect) {
        var fileUploadGroup = document.getElementById("fileUploadGroup");
        var urlGroup = document.getElementById("urlGroup");
        function toggleUploadFields() {
            var type = fileTypeSelect.value;
            if (type === "url") {
                fileUploadGroup.classList.add("d-none");
                urlGroup.classList.remove("d-none");
            } else if (type) {
                fileUploadGroup.classList.remove("d-none");
                urlGroup.classList.add("d-none");
            } else {
                fileUploadGroup.classList.remove("d-none");
                urlGroup.classList.add("d-none");
            }
        }
        fileTypeSelect.addEventListener("change", toggleUploadFields);
        toggleUploadFields();
    }

    // intersection observer for fade-in animations
    var animated = document.querySelectorAll(".fade-in, .fade-in-up");
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.style.animationPlayState = "running";
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    animated.forEach(function(el) {
        el.style.animationPlayState = "paused";
        observer.observe(el);
    });
});
