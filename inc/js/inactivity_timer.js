let inactivityTime = function (){
  let timer;
  const resetTimer = () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
      window.location.href = "../user/lockscreen.php";
    }, 300000);
  };
  window.onload = resetTimer;
  document.onmousemove = resetTimer;
  document.onkeypress = resetTimer;
};
inactivityTime();