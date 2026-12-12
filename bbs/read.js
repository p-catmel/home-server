const place = document.getElementById('place');
const threadid = new URLSearchParams(window.location.search).get('threadid');
let max = 0;
let threadresid = 0;
async function live(){
    if(threadid == null) return;
    const response = await fetch(`helper.php?id=${threadid}&max=${max}&exec=enquiry`);
    const data = await response.json();
    if(data.length == 0) return;
    max = data[data.length-1]['resid'];
    data.forEach(dat => {
        threadresid++;
        const li = document.createElement('li');
        const whole = document.createElement('div');
        const menu = document.createElement('div');
            const threadresno = document.createElement('span');
            threadresno.textContent = threadresid + ".  "
            const resid = document.createElement('span');
            resid.textContent = "No." + dat.resid;
        menu.appendChild(threadresno);
        menu.appendChild(resid);
        const body = document.createElement('div');
            const res = document.createElement('span');
            res.textContent = dat.res;
        body.appendChild(res);
        whole.appendChild(menu);
        whole.appendChild(body);
        li.appendChild(whole);
        place.appendChild(li);
    });
}
//
document.getElementById('postform').addEventListener("submit",  async function (e) {
    e.preventDefault();
    const data = new FormData(e.target);
    await fetch(`helper.php?id=${threadid}&exec=sub`,{method:"POST",body:data})
    live();
});
setInterval(() => {
    live();
}, 1000);
live()
