const place = document.getElementById('place');
const delkey = document.getElementById('delkey');
async function load() {
    const response = await fetch(`helper.php?exec=load`);
    const data = await response.json();
    const ul = document.createElement('ul');
    data.forEach(dat => {
        const li = document.createElement('li');
        const whole = document.createElement('div');
        whole.textContent = "No.  " + dat.id + "   "
        const threadtitle = document.createElement('a');
        threadtitle.textContent = dat.threadtitle;
        threadtitle.href = "read.php?threadid=" + dat.id;
        const replies = document.createElement('span');
        replies.textContent = `(${dat.replies})`;
        whole.appendChild(threadtitle);
        whole.appendChild(replies);
        li.appendChild(whole);
        ul.appendChild(li);
    });
    place.replaceChildren(ul);
}
delkey.value = localStorage.getItem('delkey') ?? '';
document.getElementById('postform').addEventListener("submit", async function (e) {
    localStorage.setItem('delkey', delkey.value);
});
setInterval(() => {
    load();
}, 300000);
load();
