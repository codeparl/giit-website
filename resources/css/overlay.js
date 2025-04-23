module.exports = function () {
    let open = {
        transform: "translate(0px, 0px) scale(1, 1)",
        opacity: "1",
    };

    let overlay = {
        position: "fixed",
        top: "0",
        left: "0",
        zIndex: "99999",
        width: "100%",
        height: "100%",
        transition: "all 0.5s ease-in-out",
        transform: "translate(0px, -100%) scale(0, 0)",
        opacity: "0",
        // backgroundColor: "rgba(0, 0, 0, 0.85)",
    };
    return { ".cp-overlay": overlay, ".cp-overlay.open": open };
};
