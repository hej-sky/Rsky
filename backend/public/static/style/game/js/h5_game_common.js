var $maskRule = $("#mask-rule"),//规则遮罩层
    $mask = $("#mask"),//红包遮罩层
    $winning = $(".winning"),//红包
    $card = $("#card"),
    $close = $("#close");
    $cardprize = $("#card").find("a");
    //link = false;//判断是否在链接跳转中

//规则
$(".rule").click(function () {
    $maskRule.show();
});
$("#close-rule").click(function () {
    $maskRule.hide();
});

/*中奖信息提示*/
function win(awards) {
    let picname;
    if(awards==1 || awards==4) {picname = "200";}
    if(awards==2 || awards==5) {picname = "100";}
    if(awards==3 || awards==6) {picname = "50";}

    //遮罩层显示
    $mask.show();
    $winning.addClass("reback");
    $cardprize.addClass("win"+picname);
    setTimeout(function () {
        $card.addClass("pull");
    }, 500);

    //关闭弹出层
    $("#close,.win,.btn").click(function () {
    //$close.click(function () {
        $mask.hide();
        $winning.removeClass("reback");
        $card.removeClass("pull");
        $("#btn").css("background-image","url('/addons/fy_lessonv2/template/mobile/images/game/rotate/button_grey.png')");
        $("#scrolllist").children("li").html("<img src='/addons/fy_lessonv2/template/mobile/style/game/image/prize/prize"+ picname +".png'>");
    });
    /*$(".win,.btn").click(function () {
        link = true;
    });*/
}

//此处可以在commonjs中合并
function queryString(name) {
    name = name.replace(/[\[]/, "\\\[").replace(/[\]]/, "\\\]");
    var regexS = "[\\?&]" + name + "=([^&#]*)";
    var regex = new RegExp(regexS);
    var results = regex.exec(window.location.search);
    if(results === null) {
        return "";
    }
    else {
        return decodeURIComponent(results[1].replace(/\+/g, " "));
    }
}



