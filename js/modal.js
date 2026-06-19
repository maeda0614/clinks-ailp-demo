document.addEventListener('DOMContentLoaded', function() {
    // 要素の取得
    var modal = document.getElementById("imgModal");
    var img = document.getElementById("frameworkImg");
    var modalImg = document.getElementById("modalImg");
    var span = document.getElementsByClassName("modal-close")[0];

    // 画像が存在しない場合は処理を中断（エラー防止）
    if (!img) return;

    // 画像をクリックした時の処理
    img.onclick = function(){
        modal.style.display = "flex"; // モーダルを表示
        modalImg.src = this.src;      // クリックした画像のパスをモーダルに渡す
        document.body.style.overflow = "hidden"; // 背景のスクロールを禁止
    }

    // 閉じるボタン（×）をクリックした時の処理
    span.onclick = function() {
        modal.style.display = "none";
        document.body.style.overflow = "auto"; // スクロール解除
    }

    // 画像以外の背景部分をクリックしても閉じるようにする
    modal.onclick = function(e) {
        if(e.target !== modalImg) {
            modal.style.display = "none";
            document.body.style.overflow = "auto"; // スクロール解除
        }
    }
});