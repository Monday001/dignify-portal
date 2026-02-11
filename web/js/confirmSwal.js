yii.confirm = function (message, okCallback, cancelCallback) {
    var title = "Confirm";
    if (message.includes("#")) {
        const messageArr = message.split("#");
        title = messageArr[0];
        message = messageArr[1];
    }

    console.log(">>>>>>swal confirm hehe::" + message);
    swal({
        title: title,
        text: message,
        icon: 'warning',
        showCancelButton: true,
        closeOnConfirm: true,
        allowOutsideClick: true
    }, okCallback);
    console.log(">>>>>>KEKEKE");
}