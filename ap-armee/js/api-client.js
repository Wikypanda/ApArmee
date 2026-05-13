/**
 * ═══════════════════════════════════════════════════════════════════════════════
 * API CLIENT - Helper JavaScript pour communiquer avec l'API d'authentification
 * ═══════════════════════════════════════════════════════════════════════════════
 * 
 * Utilisation:
 * - Incluez ce script dans votre HTML
 * - Utilisez APIClient pour faire les requêtes
 * 
 * Exemple:
 * APIClient.register('email@test.com', 'password123', 'John Doe')
 *   .then(response => response)
 *   .catch(error => error)
 */

class APIClient {
  constructor(baseUrl = 'http://localhost/ap-armee-final/api') {
    this.baseUrl = baseUrl;
  this.token = localStorage.getItem('auth_token');
  }

  /**
   * Stocke le token d'accès
   */
  setToken(token) {
    this.token = token;
  localStorage.setItem('auth_token', token);
  }

  /**
   * Récupère le token stocké
   */
  getToken() {
  return this.token || localStorage.getItem('auth_token');
  }

  /**
   * Supprime le token (déconnexion)
   */
  clearToken() {
    this.token = null;
  localStorage.removeItem('auth_token');
  }

  /**
   * Vérifie si l'utilisateur est authentifié
   */
  isAuthenticated() {
    return !!this.getToken();
  }

  /**
   * Effectue une requête HTTP à l'API
   * @param {string} endpoint - L'endpoint (ex: '/auth/login')
   * @param {string} method - La méthode HTTP (GET, POST, PUT, DELETE)
   * @param {object} data - Les données à envoyer (optionnel)
   * @returns {Promise}
   */
  async request(endpoint, method = 'GET', data = null) {
    const url = `${this.baseUrl}${endpoint}`;
    const headers = {
      'Content-Type': 'application/json',
    };

    // Ajoute le token si présent
    if (this.token) {
      headers['Authorization'] = `Bearer ${this.token}`;
    }

    const options = {
      method,
      headers,
    };

    if (data && (method === 'POST' || method === 'PUT')) {
      options.body = JSON.stringify(data);
    }

    try {
      const response = await fetch(url, options);
      const result = await response.json();

      if (!response.ok) {
        throw new Error(result.message || `HTTP ${response.status}`);
      }

      return result;
    } catch (error) {
      console.error(`API Error: ${error.message}`);
      throw error;
    }
  }

  /**
   * POST /api/auth/register - Créer un nouveau compte
   * @param {string} email
   * @param {string} password
   * @param {string} name
   * @returns {Promise}
   */
  async register(email, password, name = '') {
    const response = await this.request('/auth/register', 'POST', {
      email,
      password,
      name,
    });

    if (response.data?.access_token) {
      this.setToken(response.data.access_token);
    }

    return response;
  }

  /**
   * POST /api/auth/login - Se connecter
   * @param {string} username (email)
   * @param {string} password
   * @returns {Promise}
   */
  async login(username, password) {
    const response = await this.request('/auth/login', 'POST', {
      username,
      password,
    });

    if (response.data?.access_token) {
      this.setToken(response.data.access_token);
    }

    return response;
  }

  /**
   * POST /api/auth/token - Obtenir un token (OAuth2)
   * @param {string} username (email)
   * @param {string} password
   * @returns {Promise}
   */
  async getToken(username, password) {
    return this.login(username, password);
  }

  /**
   * GET /api/auth/me - Récupérer le profil utilisateur
   * @returns {Promise}
   */
  async getCurrentUser() {
    return this.request('/auth/me', 'GET');
  }

  /**
   * Vérifie l'authentification et redirige si nécessaire
   * @returns {Promise<boolean>} true si authentifié
   */
  async requireAuth(redirectUrl = '/login.html') {
    if (!this.isAuthenticated()) {
      window.location.href = redirectUrl;
      return false;
    }

    try {
      await this.getCurrentUser();
      return true;
    } catch (error) {
      this.clearToken();
      window.location.href = redirectUrl;
      return false;
    }
  }

  /**
   * Déconnecte l'utilisateur
   */
  logout() {
    this.clearToken();
    window.location.href = '/login.html';
  }

  // ========== TOURNOIS ==========

  /**
   * GET /api/tournois - Lister les tournois
   */
  async getTournois() {
    return this.request('/tournois', 'GET');
  }

  /**
   * GET /api/tournois/{id} - Récupérer un tournoi
   */
  async getTournoi(id) {
    return this.request(`/tournois/${id}`, 'GET');
  }

  /**
   * POST /api/tournois - Créer un tournoi
   */
  async createTournoi(data) {
    return this.request('/tournois', 'POST', data);
  }

  /**
   * PUT /api/tournois/{id} - Modifier un tournoi
   */
  async updateTournoi(id, data) {
    return this.request(`/tournois/${id}`, 'PUT', data);
  }

  /**
   * DELETE /api/tournois/{id} - Supprimer un tournoi
   */
  async deleteTournoi(id) {
    return this.request(`/tournois/${id}`, 'DELETE');
  }

  // ========== ÉQUIPES ==========

  /**
   * GET /api/equipes - Lister les équipes
   */
  async getEquipes() {
    return this.request('/equipes', 'GET');
  }

  /**
   * GET /api/equipes/{id} - Récupérer une équipe
   */
  async getEquipe(id) {
    return this.request(`/equipes/${id}`, 'GET');
  }

  /**
   * POST /api/equipes - Créer une équipe
   */
  async createEquipe(data) {
    return this.request('/equipes', 'POST', data);
  }

  /**
   * PUT /api/equipes/{id} - Modifier une équipe
   */
  async updateEquipe(id, data) {
    return this.request(`/equipes/${id}`, 'PUT', data);
  }

  /**
   * DELETE /api/equipes/{id} - Supprimer une équipe
   */
  async deleteEquipe(id) {
    return this.request(`/equipes/${id}`, 'DELETE');
  }

  /**
   * POST /api/equipes/{id}/points - Ajouter des points
   */
  async addEquipePoints(id, data) {
    return this.request(`/equipes/${id}/points`, 'POST', data);
  }

  // ========== MATCHS ==========

  /**
   * GET /api/matchs - Lister les matchs
   */
  async getMatchs() {
    return this.request('/matchs', 'GET');
  }

  /**
   * GET /api/matchs/{id} - Récupérer un match
   */
  async getMatch(id) {
    return this.request(`/matchs/${id}`, 'GET');
  }

  /**
   * POST /api/matchs - Créer un match
   */
  async createMatch(data) {
    return this.request('/matchs', 'POST', data);
  }

  /**
   * PUT /api/matchs/{id}/scores - Mettre à jour les scores
   */
  async updateMatchScores(id, data) {
    return this.request(`/matchs/${id}/scores`, 'PUT', data);
  }

  /**
   * DELETE /api/matchs/{id} - Supprimer un match
   */
  async deleteMatch(id) {
    return this.request(`/matchs/${id}`, 'DELETE');
  }

  /**
   * GET /api/matchs/{id}/winner - Récupérer le gagnant
   */
  async getMatchWinner(id) {
    return this.request(`/matchs/${id}/winner`, 'GET');
  }

  // ========== MEMBRES ==========

  /**
   * GET /api/membres - Lister les membres
   */
  async getMembres() {
    return this.request('/membres', 'GET');
  }

  /**
   * GET /api/membres/{id} - Récupérer un membre
   */
  async getMembre(id) {
    return this.request(`/membres/${id}`, 'GET');
  }

  /**
   * POST /api/membres - Créer un membre
   */
  async createMembre(data) {
    return this.request('/membres', 'POST', data);
  }

  /**
   * PUT /api/membres/{id} - Modifier un membre
   */
  async updateMembre(id, data) {
    return this.request(`/membres/${id}`, 'PUT', data);
  }

  /**
   * DELETE /api/membres/{id} - Supprimer un membre
   */
  async deleteMembre(id) {
    return this.request(`/membres/${id}`, 'DELETE');
  }
}

// Crée une instance globale de l'API Client
const api = new APIClient();

// Exporte pour usage avec modules
if (typeof module !== 'undefined' && module.exports) {
  module.exports = APIClient;
}
