const place = document.getElementById('place');
async function load(){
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
        whole.appendChild(threadtitle);
        li.appendChild(whole);
        ul.appendChild(li);
    });
    place.replaceChildren(ul);
}
setInterval(() => {
    load();
}, 300000);
load();
