// 40 سوال استاندارد MBTI
const questions = [
    // E/I
    {q:"You enjoy social gatherings.",dim:"EI",reverse:false},
    {q:"You prefer spending time alone.",dim:"EI",reverse:true},
    {q:"You find energy in being around people.",dim:"EI",reverse:false},
    {q:"You feel drained after social events.",dim:"EI",reverse:true},
    {q:"You like meeting new people.",dim:"EI",reverse:false},
    {q:"You enjoy solitude more than parties.",dim:"EI",reverse:true},
    {q:"You talk a lot in groups.",dim:"EI",reverse:false},
    {q:"You keep to yourself most of the time.",dim:"EI",reverse:true},
    {q:"You feel comfortable in crowds.",dim:"EI",reverse:false},
    {q:"You prefer calm environments.",dim:"EI",reverse:true},
  
    // S/N
    {q:"You focus on facts rather than ideas.",dim:"SN",reverse:false},
    {q:"You rely on imagination more than reality.",dim:"SN",reverse:true},
    {q:"You notice details easily.",dim:"SN",reverse:false},
    {q:"You think about possibilities more than present facts.",dim:"SN",reverse:true},
    {q:"You trust concrete evidence.",dim:"SN",reverse:false},
    {q:"You enjoy abstract thinking.",dim:"SN",reverse:true},
    {q:"You like practical solutions.",dim:"SN",reverse:false},
    {q:"You are drawn to theoretical concepts.",dim:"SN",reverse:true},
    {q:"You remember exact facts.",dim:"SN",reverse:false},
    {q:"You enjoy brainstorming ideas.",dim:"SN",reverse:true},
  
    // T/F
    {q:"You make decisions logically.",dim:"TF",reverse:false},
    {q:"You prioritize harmony over logic.",dim:"TF",reverse:true},
    {q:"You focus on objective analysis.",dim:"TF",reverse:false},
    {q:"You consider others' feelings when deciding.",dim:"TF",reverse:true},
    {q:"You are guided by reason.",dim:"TF",reverse:false},
    {q:"You value empathy more than efficiency.",dim:"TF",reverse:true},
    {q:"You like rational explanations.",dim:"TF",reverse:false},
    {q:"You consider emotions in decisions.",dim:"TF",reverse:true},
    {q:"You are critical in thinking.",dim:"TF",reverse:false},
    {q:"You care about people's feelings.",dim:"TF",reverse:true},
  
    // J/P
    {q:"You like detailed plans.",dim:"JP",reverse:false},
    {q:"You prefer spontaneous actions.",dim:"JP",reverse:true},
    {q:"You stick to schedules.",dim:"JP",reverse:false},
    {q:"You dislike strict routines.",dim:"JP",reverse:true},
    {q:"You finish tasks before deadlines.",dim:"JP",reverse:false},
    {q:"You are flexible with your plans.",dim:"JP",reverse:true},
    {q:"You organize your environment.",dim:"JP",reverse:false},
    {q:"You enjoy last-minute changes.",dim:"JP",reverse:true},
    {q:"You prefer structured tasks.",dim:"JP",reverse:false},
    {q:"You adapt easily to new situations.",dim:"JP",reverse:true},
  ];
  
  let index=0;
  let scores={EI:0,SN:0,TF:0,JP:0};
  
  function render(){
      if(index>=questions.length){ showResult(); return; }
      let q=questions[index];
      document.getElementById("mbtiApp").innerHTML=`
          <div class="question">
              <h2>${q.q}</h2>
              <div class="options">
                  <button onclick="answer(1)">Strongly Disagree</button>
                  <button onclick="answer(2)">Disagree</button>
                  <button onclick="answer(3)">Neutral</button>
                  <button onclick="answer(4)">Agree</button>
                  <button onclick="answer(5)">Strongly Agree</button>
              </div>
          </div>
      `;
      document.getElementById("progressBar").style.width=((index/questions.length)*100)+"%";
  }
  
  function answer(value){
      let q=questions[index];
      let score = q.reverse ? (6-value) : value;
      scores[q.dim]+=score;
      index++;
      render();
  }
  
  function showResult(){
      function calc(dim,positive,negative){ return scores[dim]>=10?positive:negative; }
      let type="";
      type+=calc("EI","E","I");
      type+=calc("SN","S","N");
      type+=calc("TF","T","F");
      type+=calc("JP","J","P");
  
      // توضیحات کامل شخصیت
      const descriptions = {
          "ISTJ":"Responsible, practical, and detail-oriented.",
          "ISFJ":"Caring, reliable, and organized.",
          "INFJ":"Insightful, idealistic, and empathetic.",
          "INTJ":"Strategic, analytical, and independent.",
          "ISTP":"Practical, logical, and adaptable.",
          "ISFP":"Sensitive, artistic, and flexible.",
          "INFP":"Idealistic, empathetic, and introspective.",
          "INTP":"Analytical, curious, and inventive.",
          "ESTP":"Energetic, practical, and action-oriented.",
          "ESFP":"Outgoing, fun-loving, and spontaneous.",
          "ENFP":"Enthusiastic, creative, and imaginative.",
          "ENTP":"Inventive, curious, and energetic.",
          "ESTJ":"Organized, practical, and decisive.",
          "ESFJ":"Friendly, cooperative, and conscientious.",
          "ENFJ":"Charismatic, empathetic, and inspiring.",
          "ENTJ":"Confident, strategic, and efficient."
      };
  
      document.getElementById("mbtiApp").innerHTML=`
          <div class="result-box">
              <h2>Your Personality Type</h2>
              <h1>${type}</h1>
              <p>${descriptions[type]}</p>
          </div>
      `;
  }
  
  render();
  