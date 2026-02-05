// 改行タグをjsに反映
const nl2br = (str) => {
    str = str.replace(/\r\n/g, "<br />");
    str = str.replace(/(\n|\r)/g, "<br />");
    return str;
};


// 初期表示を当日として取得
const getToday = (addMonth = 0) => {
    const today = new Date();
    // addMonth分翌月表示
    today.setMonth(today.getMonth() + addMonth);

    const year = today.getFullYear();
    const month = ('0' + (today.getMonth() + 1)).slice(-2)
    const day = ('0' + today.getDate()).slice(-2)
    return year + '-' + month + '-' + day;
}

// 関数を別ファイルで使い回すための記述
export { nl2br, getToday };
