const API_ADD = 'php/add_record.php';
const API_FETCH = 'php/fetch_records.php';
const API_SAVE_BUDGET = 'php/save_budget.php';
const API_SAVE_GOAL = 'php/save_goal.php';
const API_ADD_SAVINGS = 'php/add_savings.php';

let currentFilter = 'all';

document.addEventListener('DOMContentLoaded', () => {
  // Index page quick add form
  document.getElementById('quickAddForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const title = document.getElementById('q_title').value;
    const amount = parseFloat(document.getElementById('q_amount').value) || 0;
    const category = document.getElementById('q_category').value;
    const type = document.getElementById('q_type').value;
    const form = new FormData(); 
    form.append('title', title); 
    form.append('amount', amount); 
    form.append('category', category); 
    form.append('type', type);
    
    try {
      const res = await fetch(API_ADD, { method:'POST', body: form });
      const j = await res.json(); 
      alert(j.message || (j.success ? 'Added successfully' : 'Failed'));
      if (j.success) {
        loadEntries(); 
        e.target.reset();
      }
    } catch(err) {
      alert('Error: ' + err.message);
    }
  });

  // Dashboard quick add form
  document.getElementById('quickAddFormDashboard')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const title = document.getElementById('q_title_d').value;
    const amount = parseFloat(document.getElementById('q_amount_d').value) || 0;
    const category = document.getElementById('q_category_d').value;
    const type = document.getElementById('q_type_d').value;
    const form = new FormData(); 
    form.append('title', title); 
    form.append('amount', amount); 
    form.append('category', category); 
    form.append('type', type);
    
    try {
      const res = await fetch(API_ADD, { method:'POST', body: form }); 
      const j = await res.json(); 
      alert(j.message || (j.success ? 'Added successfully' : 'Failed'));
      if (j.success) {
        loadEntries(currentFilter === 'all' ? null : currentFilter); 
        e.target.reset();
      }
    } catch(err) {
      alert('Error: ' + err.message);
    }
  });

  // Index page budget save
  document.getElementById('saveBudget')?.addEventListener('click', async () => {
    const v = parseFloat(document.getElementById('budget_amount').value || 0);
    if (v <= 0) {
      alert('Please enter a valid budget amount');
      return;
    }
    const body = new URLSearchParams(); 
    body.append('monthly_budget', v);
    
    try {
      const r = await fetch(API_SAVE_BUDGET, { method:'POST', body }); 
      const j = await r.json(); 
      alert(j.message || (j.success ? 'Budget saved successfully' : 'Failed'));
      if (j.success) {
        updateBudgetUI();
      }
    } catch(err) {
      alert('Error: ' + err.message);
    }
  });

  // Index page goal save
  document.getElementById('saveGoal')?.addEventListener('click', async () => {
    const amt = parseFloat(document.getElementById('goal_amount').value || 0);
    const d = document.getElementById('goal_date').value || '';
    if (amt <= 0) {
      alert('Please enter a valid goal amount');
      return;
    }
    const body = new URLSearchParams(); 
    body.append('goal_amount', amt); 
    body.append('goal_date', d);
    
    try {
      const r = await fetch(API_SAVE_GOAL, { method:'POST', body }); 
      const j = await r.json(); 
      alert(j.message || (j.success ? 'Goal saved successfully' : 'Failed'));
      if (j.success) {
        updateGoalUI();
      }
    } catch(err) {
      alert('Error: ' + err.message);
    }
  });

  // Dashboard budget save
  document.getElementById('setBudgetBtn')?.addEventListener('click', async () => {
    const v = parseFloat(document.getElementById('budget_input').value || 0);
    if (v <= 0) {
      alert('Please enter a valid budget amount');
      return;
    }
    const body = new URLSearchParams(); 
    body.append('monthly_budget', v);
    
    try {
      const r = await fetch(API_SAVE_BUDGET, { method:'POST', body }); 
      const j = await r.json(); 
      alert(j.message || (j.success ? 'Budget set successfully' : 'Failed'));
      if (j.success) {
        updateBudgetUI();
      }
    } catch(err) {
      alert('Error: ' + err.message);
    }
  });

  // Dashboard goal save
  document.getElementById('saveGoalBtn')?.addEventListener('click', async () => {
    const amt = parseFloat(document.getElementById('goal_amount_d').value || 0);
    const d = document.getElementById('goal_date_d').value || '';
    if (amt <= 0) {
      alert('Please enter a valid goal amount');
      return;
    }
    const body = new URLSearchParams(); 
    body.append('goal_amount', amt); 
    body.append('goal_date', d);
    
    try {
      const r = await fetch(API_SAVE_GOAL, { method:'POST', body }); 
      const j = await r.json(); 
      alert(j.message || (j.success ? 'Goal saved successfully' : 'Failed'));
      if (j.success) {
        updateGoalUI();
      }
    } catch(err) {
      alert('Error: ' + err.message);
    }
  });

  // Dashboard - Add to Savings
  document.getElementById('addSavingsBtn')?.addEventListener('click', async () => {
    const amt = parseFloat(document.getElementById('savings_input').value || 0);
    if (amt <= 0) {
      alert('Please enter a valid savings amount');
      return;
    }
    
    const body = new URLSearchParams();
    body.append('amount', amt);
    
    try {
      const r = await fetch(API_ADD_SAVINGS, { method:'POST', body });
      const j = await r.json();
      alert(j.message || (j.success ? 'Savings added successfully' : 'Failed'));
      if (j.success) {
        document.getElementById('savings_input').value = '';
        updateGoalUI();
      }
    } catch(err) {
      alert('Error: ' + err.message);
    }
  });

  // Index page - Add to Savings
  document.getElementById('addSavingsHomeBtn')?.addEventListener('click', async () => {
    const amt = parseFloat(document.getElementById('savings_input_home').value || 0);
    if (amt <= 0) {
      alert('Please enter a valid savings amount');
      return;
    }
    
    const body = new URLSearchParams();
    body.append('amount', amt);
    
    try {
      const r = await fetch(API_ADD_SAVINGS, { method:'POST', body });
      const j = await r.json();
      alert(j.message || (j.success ? 'Savings added successfully' : 'Failed'));
      if (j.success) {
        document.getElementById('savings_input_home').value = '';
        updateGoalUI();
      }
    } catch(err) {
      alert('Error: ' + err.message);
    }
  });

  // Refresh button
  document.getElementById('refreshBtn')?.addEventListener('click', () => { 
    loadEntries(); 
  });

  // Initial load
  loadEntries();
  updateBudgetUI();
  updateGoalUI();
});

async function loadEntries(type=null) {
  try {
    let url = API_FETCH;
    if (type && type !== 'all') {
      url += '?type=' + type;
    }
    const res = await fetch(url);
    const data = await res.json();
    
    if (!Array.isArray(data)) {
      console.error('Invalid data format:', data);
      return;
    }
    
    renderEntries(data); 
    calculateSummary(data);
    
    // Update budget and goal after loading entries
    updateBudgetUI();
    updateGoalUI();
  } catch (err) { 
    console.error('Error loading entries:', err); 
  }
}

function renderEntries(data) {
  const container = document.getElementById('expenseList') || document.getElementById('entriesList');
  if (!container) return;
  
  container.innerHTML = '';
  
  if (!Array.isArray(data) || data.length === 0) { 
    container.innerHTML = '<p class="muted">No entries yet.</p>'; 
    return; 
  }
  
  data.forEach(item => {
    const el = document.createElement('div'); 
    el.className = 'entry';
    const sign = item.type === 'income' ? '+' : '-';
    const colorClass = item.type === 'income' ? 'income-amount' : 'expense-amount';
    el.innerHTML = `
      <div>
        <strong>${item.title}</strong> 
        <span class="muted">${item.category} • ${item.date}</span>
      </div>
      <div>
        <strong class="${colorClass}">${sign} ₹${parseFloat(item.amount).toFixed(2)}</strong>
      </div>
    `;
    container.appendChild(el);
  });
}

function calculateSummary(data) {
  let totalExpense = 0, totalIncome = 0;
  
  if (Array.isArray(data)) {
    data.forEach(i => { 
      if (i.type === 'income') {
        totalIncome += parseFloat(i.amount) || 0;
      } else {
        totalExpense += parseFloat(i.amount) || 0;
      }
    });
  }
  
  const balance = totalIncome - totalExpense;
  
  const incomeEl = document.getElementById('totalIncome');
  const expenseEl = document.getElementById('totalExpense');
  const balanceEl = document.getElementById('balance');
  
  if (incomeEl) incomeEl.textContent = '₹' + totalIncome.toFixed(2);
  if (expenseEl) expenseEl.textContent = '₹' + totalExpense.toFixed(2);
  if (balanceEl) {
    balanceEl.textContent = '₹' + balance.toFixed(2);
    balanceEl.style.color = balance >= 0 ? '#059669' : '#dc2626';
  }
}

async function updateBudgetUI() {
  try {
    // First get all entries to calculate total expense
    const entriesRes = await fetch(API_FETCH);
    const entries = await entriesRes.json();
    
    let totalExpense = 0;
    if (Array.isArray(entries)) {
      entries.forEach(i => {
        if (i.type === 'expense') {
          totalExpense += parseFloat(i.amount) || 0;
        }
      });
    }
    
    // Get budget data
    const res = await fetch(API_FETCH + '?meta=budget');
    const j = await res.json();
    
    const wrap = document.getElementById('budgetProgress') || document.getElementById('budgetWrap');
    if (!wrap) return;
    
    if (!j || !j.monthly_budget || parseFloat(j.monthly_budget) <= 0) { 
      wrap.style.display = 'none'; 
      return; 
    }
    
    wrap.style.display = 'block';
    
    const budgetAmount = parseFloat(j.monthly_budget);
    const pct = Math.min(100, (totalExpense / budgetAmount) * 100);
    
    const bar = document.getElementById('progressBar') || document.getElementById('budgetBar'); 
    if (bar) {
      bar.style.width = pct + '%';
      // Change color based on percentage
      if (pct >= 90) {
        bar.style.background = 'linear-gradient(90deg, #ef4444, #dc2626)';
      } else if (pct >= 80) {
        bar.style.background = 'linear-gradient(90deg, #f59e0b, #d97706)';
      } else {
        bar.style.background = 'linear-gradient(90deg, #00d4ff, #0070d6)';
      }
    }
    
    const label = document.getElementById('progressLabel') || document.getElementById('budgetText'); 
    if (label) {
      label.textContent = `Used ₹${totalExpense.toFixed(2)} of ₹${budgetAmount.toFixed(2)} (${pct.toFixed(1)}%)`;
    }
    
    // Alert if budget exceeded
    if (pct >= 80 && !sessionStorage.getItem('budget_alert_shown')) { 
      alert('💡 Warning: You have used ' + pct.toFixed(1) + '% of your monthly budget!'); 
      sessionStorage.setItem('budget_alert_shown', '1'); 
    }
  } catch (e) { 
    console.error('Error updating budget UI:', e); 
  }
}

async function updateGoalUI() {
  try {
    // Get goal data with current savings
    const res = await fetch(API_FETCH + '?meta=goal');
    const j = await res.json();
    
    const wrap = document.getElementById('goalWrap');
    if (!wrap) return;
    
    if (!j || !j.goal_amount || parseFloat(j.goal_amount) <= 0) { 
      wrap.style.display = 'none'; 
      return; 
    }
    
    wrap.style.display = 'block';
    
    const goalAmount = parseFloat(j.goal_amount);
    const currentSavings = parseFloat(j.current_savings) || 0;
    const pct = Math.min(100, (currentSavings / goalAmount) * 100);
    
    const bar = document.getElementById('goalBar'); 
    if (bar) {
      bar.style.width = pct + '%';
      if (pct >= 100) {
        bar.style.background = 'linear-gradient(90deg, #10b981, #059669)';
      }
    }
    
    const label = document.getElementById('goalLabel') || document.getElementById('goalText'); 
    if (label) {
      label.textContent = `Saved ₹${currentSavings.toFixed(2)} of ₹${goalAmount.toFixed(2)} (${pct.toFixed(1)}%)`;
      
      // Add goal date if available
      if (j.goal_date) {
        label.textContent += ` • Target: ${j.goal_date}`;
      }
    }
    
    if (pct >= 100 && !sessionStorage.getItem('goal_reached')) { 
      alert('🎉 Congratulations! You have reached your savings goal!'); 
      sessionStorage.setItem('goal_reached', '1'); 
    }
  } catch (e) { 
    console.error('Error updating goal UI:', e); 
  }
}

// Filter view function for dashboard
window.filterView = function(type) { 
  currentFilter = type;
  if (type === 'all') {
    loadEntries(null);
  } else {
    loadEntries(type);
  }
};