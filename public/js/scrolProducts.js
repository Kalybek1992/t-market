
document.addEventListener("DOMContentLoaded",()=>{const e=()=>{fetch("/scroll",{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({message:"hello scrol"})}).then(o=>o.json()).then(o=>{console.log("Response:",o)})};window.addEventListener("scroll",()=>{const o=window.scrollY+window.innerHeight,n=document.body.offsetHeight-100;o>=n&&e()})});
