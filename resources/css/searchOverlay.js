module.exports =function () {
  let close  =  {
        borderRadius: "50%",
        position: "absolute",
        zIndex:'5',
        top: "15px",
       // right: "15px",
        color: "#fff",
       // backgroundColor: "#5fb759", -> managed by end user
        outline: "none",
        opacity: "1",
        display: "inline-block",
        width: "30px",
        height: "30px",
        textAlign: "center",
        lineHeight: "30px",
        fontSize: "22px"
    }
    let input = {
        position: "absolute",
        top: "20%",
        width: "75%",
        color: "white",
        backgroundColor: "rgba(0, 0, 0, 0)",
        //fontSize: "60px",
        fontWeight: "300",
        textAlign: "center",
        border: "0px",
        margin: "0px auto",
        marginTop: "-51px",
        paddingLeft:" 30px",
        paddingRight:" 30px",
        outline: "none",
        boxShadow:"none"
    }
    let open = {
        transform: "translate(0px, 0px) scale(1, 1)",
        opacity: "1"
    }

    let submitButton = {
        color: "#fff",
        position: "absolute",
        textTransform: "uppercase",
        borderRadius: "20px",
        fontSize: "13px",
        fontWeight: "600",
        padding: "11px 25px",
        letterSpacing: "1px",
        transform:" translateX(-15%)",
        top:" 20%",
        left: "50%",
        marginTop: "61px",
        marginLeft: "-45px",
       // backgroundColor: "#5fb759", -> managed by end user
        border: "black",
    }

    let overlay  = {
        position: 'fixed',
        top:0,
        left:0,
        right:0,
        zIndex:'9999999999',
        width:"100%",
        height:"100%",
        transition: "all 0.5s ease-in-out",
        transform:"translate(0px, -100%) scale(0, 0)",
        opacity:"0",
        backgroundColor:"rgba(0, 0, 0, 0.85)",
        ".close":close,
        "input":input,
        "button[type=submit]":submitButton
    }
   return {'.cp-search-overlay':overlay,
           ".cp-search-overlay.open":open}

}
